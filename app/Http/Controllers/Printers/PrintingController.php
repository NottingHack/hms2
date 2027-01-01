<?php

namespace App\Http\Controllers\Printers;

use App\Http\Controllers\Controller;
use HMS\Entites\User;
use HMS\Entities\Printers\Printer;
use HMS\Entities\Printers\PrinterJob;
use HMS\Repositories\Printers\PrinterRepository;
use HMS\Repositories\Printers\PrinterJobRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use obray\ipp\Printer as IPPPrinter;

class PrintingController extends Controller
{
    /**
     * @var PrinterRepository $printerRepository
     */
    protected $printerRepository;

    /**
     * @var PrinterJobRepository $printerJobRepository
     */
    protected $printerJobRepository;

    /**
     * Create a new controller instance.
     *
     * @param PrinterRepository $printerRepository
     * @param PrinterJobRepository $printerJobRepository
     */
    public function __construct(PrinterRepository $printerRepository, PrinterJobRepository $printerJobRepository)
    {
        $this->printerRepository = $printerRepository;
        $this->printerJobRepository = $printerJobRepository;

        $this->middleware('can:printers.print')->only(['index']);
        $this->middleware('can:printers.edit')->only(['edit', 'update', 'destroy']);
    }

    /**
     * Show the printers.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('printing.index')->with([
            'printers' => $this->printerRepository->findAll(),
            'user' => Auth::user()
        ]);
    }

    /**
     * Paginate a history of user's jobs.
     *
     * @return \Illuminate\Http\Response
     */
    public function jobs()
    {
        return view('printing.jobs')->with([
            'printerJobs' => $this->printerJobRepository->paginateByUser(Auth::user()),
        ]);
    }

    /**
     * Display a form for PDF file upload to be printed.
     *
     * @return \Illuminate\Http\Response
     */
    public function webPrint()
    {
        return view('printing.webprint')->with([
            'printers' => $this->printerRepository->findAll(),
        ]);
    }

    /**
     * Handle web printing submission.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function submitWebPrint(Request $request)
    {
        $request->validate([
            'printer' => 'required|integer',
            'pdf' => 'required|mimes:pdf'
        ]);

        $printer = $this->printerRepository->findOneByPrinterId($request->printer);

        $pdf = $request->file('pdf');

        $curlOptions = config('hms.printers.ipp.curlOptions');
        $userPrinterUri = route('ipp.user', $printer->getUserEndpoint(Auth::user()));
        $userPrinter = new IPPPrinter($userPrinterUri, '', '', $curlOptions);

        $response = $userPrinter->printJob(file_get_contents($pdf->getRealPath()), 1, [
            'document/format' => $pdf->getMimeType(),
            'job-name' => 'WebPrint - ' . $pdf->getClientOriginalName(),
        ]);

        return redirect(route('printing.jobs'));
    }
}
