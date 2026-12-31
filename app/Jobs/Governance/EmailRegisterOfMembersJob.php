<?php

namespace App\Jobs\Governance;

use App\Notifications\Governance\RegisterOfMembersPdf;
use Barryvdh\DomPDF\Facade\Pdf;
use HMS\Entities\User;
use HMS\Repositories\Governance\RegisterOfMembersRepository;
use HMS\Repositories\UserRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;

class EmailRegisterOfMembersJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable;

    /**
     * The number of seconds the job can run before timing out.
     * Must stay below the redis queue connection's retry_after.
     *
     * @var int
     */
    public $timeout = 500;

    /**
     * Fail on a timeout instead of retrying, as a retry would only take just as long.
     *
     * @var bool
     */
    public $failOnTimeout = true;

    /**
     * The number of seconds after which the unique lock is released.
     *
     * @var int
     */
    public $uniqueFor = 1800;

    /**
     * How many records to render at a time, ten full pages of seven.
     *
     * @var int
     */
    protected const RECORDS_PER_BATCH = 70;

    /**
     * @var int
     */
    protected $userId;

    /**
     * Create a new job instance.
     *
     * @param User $user The user to send the register to.
     */
    public function __construct(User $user)
    {
        // just the id, so that the users details don't end up in the queue
        $this->userId = $user->getId();
    }

    /**
     * Only one waiting or running request per user.
     *
     * @return string
     */
    public function uniqueId(): string
    {
        return (string) $this->userId;
    }

    /**
     * Execute the job.
     *
     * @param RegisterOfMembersRepository $registerOfMembersRepository
     * @param UserRepository $userRepository
     *
     * @return void
     */
    public function handle(
        RegisterOfMembersRepository $registerOfMembersRepository,
        UserRepository $userRepository
    ): void {
        $user = $userRepository->findOneById($this->userId);

        if (is_null($user)) {
            return;
        }

        $pdf = $this->buildPdf($registerOfMembersRepository);

        $user->notify(new RegisterOfMembersPdf($pdf));
    }

    /**
     * Render the register.
     *
     * @param RegisterOfMembersRepository $registerOfMembersRepository
     *
     * @return string PDF file content
     */
    protected function buildPdf(RegisterOfMembersRepository $registerOfMembersRepository): string
    {
        $records = collect($registerOfMembersRepository->findAll())->map(fn ($record) => [
            'fullname' => $record->getFullname(),
            'startedAt' => $record->getStartedAt()->toDateString(),
            'endedAt' => $record->getEndedAt()?->toDateString(),
        ]);

        $serviceAddress = str(config('branding.company_name'))->append('<br>')
            ->append(config('branding.space_address_1'))->append('<br>')
            ->append(config('branding.space_address_2'))->append('<br>');

        if (config('branding.space_address_3')) {
            $serviceAddress = $serviceAddress->append(config('branding.space_address_3'))->append('<br>');
        }
        $serviceAddress = $serviceAddress->append(config('branding.space_city'))->append('<br>');

        if (config('branding.space_county')) {
            $serviceAddress = $serviceAddress->append(config('branding.space_county'))->append('<br>');
        }
        $serviceAddress = $serviceAddress->append(config('branding.space_postcode'));

        // At every page break dompdf goes back over all the rows still to come, so one long table gets
        // very slow. Render it in batches instead, that all draw on to the same canvas.
        $pdf = null;
        $canvas = null;
        foreach ($records->chunk(self::RECORDS_PER_BATCH) as $batch) {
            $pdf = Pdf::setPaper('a4')
                ->loadView('pdfs.governance.registerOfMembers', [
                    'registerOfMembers' => $batch,
                    'serviceAddress' => $serviceAddress,
                ]);

            if ($canvas) {
                $canvas->new_page();
                $pdf->getDomPDF()->setCanvas($canvas);
                $pdf->getDomPDF()->getFontMetrics()->setCanvas($canvas);
            }

            $pdf->render();
            $canvas = $pdf->getDomPDF()->getCanvas();
            gc_collect_cycles();
        }

        // The page total is only known once everything is rendered, so add the page numbers last.
        $fontMetrics = $pdf->getDomPDF()->getFontMetrics();
        $font = $fontMetrics->getFont('DejaVu Sans');
        $size = 9; // 12px in points
        $pageCount = $canvas->get_page_count();
        $width = $fontMetrics->getTextWidth('Page ' . $pageCount . ' of ' . $pageCount, $font, $size);
        $canvas->page_text(
            ($canvas->get_width() - $width) / 2,
            $canvas->get_height() - 58,
            'Page {PAGE_NUM} of {PAGE_COUNT}',
            $font,
            $size
        );

        return $pdf->output();
    }
}
