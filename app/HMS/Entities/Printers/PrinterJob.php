<?php

namespace HMS\Entities\Printers;

use Carbon\Carbon;
use HMS\Entities\User;
use HMS\Traits\Entities\Timestampable;
use Illuminate\Support\Str;
use obray\ipp\Job as IPPJob;
use obray\ipp\transport\IPPPayload;

class PrinterJob
{
    use Timestampable;

    /**
     * @var int
     */
    protected $jobId;

    /**
     * @var User
     */
    protected $user;

    /**
     * @var Printer
     */
    protected $printer;

    /**
     * @var int
     */
    protected $ippJobId;

    /**
     * @var int
     */
    protected $status;

    /**
     * @var string
     */
    protected $jobName;

    /**
     * @var int
     */
    protected $pagesA4Black;

    /**
     * @var int
     */
    protected $pagesA4Colour;

    /**
     * @var int
     */
    protected $pagesA3Black;

    /**
     * @var int
     */
    protected $pagesA3Colour;

    /**
     * @var Carbon
     */
    protected $deletedAt;

    /**
     * @var Carbon
     */
    protected $updatedAt;

    /**
     * @var Carbon
     */
    protected $createdAt;

    /**
     * Create a new instance of PrinterJob.
     *
     * @param Printer $printer
     *
     * @return self
     */
    public function __construct($printer)
    {
        $this->printer = $printer;

        $this->pagesA4Black = 0;
        $this->pagesA4Colour = 0;
        $this->pagesA3Black = 0;
        $this->pagesA3Colour = 0;
    }

    /**
     * Get the job's id.
     *
     * @return int
     */
    public function getJobId(): int
    {
        return $this->jobId;
    }

    /**
     * Get the user who created / submitted this job.
     *
     * @return User
     */
    public function getUser(): User
    {
        return $this->user;
    }

    /**
     * Set the user who owns this job.
     *
     * @param User $user
     *
     * @return self
     */
    public function setUser($user): self
    {
        $this->user = $user;

        return $this;
    }

    /**
     * Get the printer which printed this job.
     *
     * @return Printer
     */
    public function getPrinter(): Printer
    {
        return $this->printer;
    }

    /**
     * Set the printer which printed the job.
     *
     * @param Printer $printer
     *
     * @return self
     */
    public function setPrinter(Printer $printer): self
    {
        $this->printer = $printer;

        return $this;
    }

    /**
     * Get the printer job status as an enum of PrinterJobStatus.
     *
     * @return int
     */
    public function getStatus(): int
    {
        return $this->status;
    }

    /**
     * Get the printer job status as a string.
     *
     * @return string
     */
    public function getStatusString(): string
    {
        return PrinterJobStatus::TYPE_STRINGS[$this->status];
    }

    /**
     * Set the printer job status.
     *
     * @param int $status
     *
     * @return self
     */
    public function setStatus(int $status): self
    {
        $this->status = $status;

        return $this;
    }

    /**
     * Get the job name.
     *
     * @return string
     */
    public function getJobName(): string
    {
        return $this->jobName;
    }

    /**
     * Set the job name.
     *
     * @param string $jobName
     *
     * @return self
     */
    public function setJobName($jobName): self
    {
        $this->jobName = $jobName;

        return $this;
    }

    /**
     * Get the remote job ID (e.g. the one from cups).
     *
     * @return int
     */
    public function getIppJobId(): int
    {
        return $this->ippJobId;
    }

    /**
     * Set the remote job ID (e.g. from cups).
     *
     * @param int $ippJobId
     *
     * @return self
     */
    public function setIppJobId($ippJobId): self
    {
        $this->ippJobId = $ippJobId;

        return $this;
    }

    /**
     * Set the number of A4 B/W impressions.
     *
     * @param int $pages
     *
     * @return self
     */
    public function setPagesA4Black($pages): self
    {
        $this->pagesA4Black = $pages;

        return $this;
    }

    /**
     * Get the number of A4 B/W impressions.
     *
     * @return int
     */
    public function getPagesA4Black(): int
    {
        return $this->pagesA4Black;
    }

    /**
     * Set the number of A4 Colour impressions.
     *
     * @param int $pages
     *
     * @return self
     */
    public function setPagesA4Colour($pages): self
    {
        $this->pagesA4Colour = $pages;

        return $this;
    }

    /**
     * Get the number of A4 Colour impressions.
     *
     * @return int
     */
    public function getPagesA4Colour(): int
    {
        return $this->pagesA4Colour;
    }

    /**
     * Set the number of A3 B/W impressions.
     *
     * @param int $pages
     *
     * @return self
     */
    public function setPagesA3Black($pages): self
    {
        $this->pagesA3Black = $pages;

        return $this;
    }

    /**
     * Get the number of A3 B/W impressions.
     *
     * @return int
     */
    public function getPagesA3Black(): int
    {
        return $this->pagesA3Black;
    }

    /**
     * Set the number of A3 Colour impressions.
     *
     * @param int $pages
     *
     * @return self
     */
    public function setPagesA3Colour($pages): self
    {
        $this->pagesA3Colour = $pages;

        return $this;
    }

    /**
     * Get the number of A3 Colour impressions.
     *
     * @return int
     */
    public function getPagesA3Colour(): int
    {
        return $this->pagesA3Colour;
    }

    /**
     * Get the date/time this job was created.
     *
     * @return Carbon
     */
    public function getCreatedAt(): Carbon
    {
        return $this->createdAt;
    }

    /**
     * Get a description of this job.
     *
     * @return string
     */
    public function __toString(): string
    {
        $string = 'Job';
        if ($this->jobName) {
            $string = 'Job [' . Str::limit($this->jobName, 10) . ']';
        }
        $string .= ' to [' . $this->printer->getPrinterName() . '] (';

        $pageStrings = [];

        if ($this->pagesA4Black) {
            $pageStrings[] = $this->pagesA4Black . ' x A4 B/W';
        }
        if ($this->pagesA4Colour) {
            $pageStrings[] = $this->pagesA4Colour . ' x A4 Colour';
        }
        if ($this->pagesA3Black) {
            $pageStrings[] .= $this->pagesA3Black . ' x A3 B/W';
        }
        if ($this->pagesA3Colour) {
            $pageStrings[] .= $this->pagesA3Colour . ' x A3 Colour';
        }

        $string .= implode(', ', $pageStrings);

        $string .= ')';

        return $string;
    }

    /**
     * Calculate the total cost in pence of this job.
     *
     * @return int
     */
    public function getCost(): int
    {
        return ($this->pagesA4Black * $this->printer->getCostA4Black()) +
               ($this->pagesA4Colour * $this->printer->getCostA4Colour()) +
               ($this->pagesA3Black * $this->printer->getCostA3Black()) +
               ($this->pagesA3Colour * $this->printer->getCostA3Colour());
    }

    /**
     * Get the remote job attributes.
     *
     * @return IPPPayload
     */
    public function getIppJobAttributes(): IPPPayload
    {
        $curlOptions = config('hms.printers.ipp.curlOptions');

        $ippJob = new IPPJob(
            $this->getPrinter()->getIppUri(),
            $this->getIppJobId(),
            $this->getPrinter()->getIppUsername(),
            $this->getPrinter()->getIppPassword(),
            $curlOptions);

        return $ippJob->getJobAttributes(1, [
            'job-id', 'job-state', 'job-impressions-completed',
        ]);
    }
}
