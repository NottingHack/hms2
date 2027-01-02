<?php

namespace App\Http\Controllers\Printers;

use App\Http\Controllers\Controller;
use HMS\Entities\Printers\Printer;
use HMS\Repositories\Printers\PrinterJobRepository;
use HMS\Repositories\Printers\PrinterRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use obray\ipp\Printer as IPPPrinter;

class PrintingController extends Controller
{
    /**
     * @var PrinterRepository
     */
    protected $printerRepository;

    /**
     * @var PrinterJobRepository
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

        $this->middleware('can:printers.print')->only(['index', 'jobs', 'webprint', 'submitWebPrint']);
        $this->middleware('can:printers.edit')->only(['editPrinter', 'submitEditPrinter', 'addPrinter', 'submitAddPrinter']);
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
            'user' => Auth::user(),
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
            'pdf' => 'required|mimes:pdf',
        ]);

        $printer = $this->printerRepository->findOneByPrinterId($request->printer);

        $pdf = $request->file('pdf');

        $curlOptions = config('hms.printers.ipp.curlOptions');
        $userPrinterUri = route('ipp.user', $printer->getUserEndpoint(Auth::user()));
        $userPrinter = new IPPPrinter($userPrinterUri, '', '', $curlOptions);

        $response = $userPrinter->printJob($pdf->get(), 1, [
            'document/format' => $pdf->getMimeType(),
            'job-name' => 'WebPrint - ' . $pdf->getClientOriginalName(),
        ]);

        return redirect(route('printing.jobs'));
    }

    public function addPrinter()
    {
        $printer = new Printer();

        return view('printing.create')
            ->with('printer', $printer);
    }

    public function submitAddPrinter(Request $request)
    {
        $request->validate([
            'printerName' => 'required|string|max:255',
            'ippUri' => 'required|string|max:255',
            'costA4Black' => 'required|int|min:0',
            'costA4Colour' => 'required|int|min:0',
            'costA3Black' => 'required|int|min:0',
            'costA3Colour' => 'required|int|min:0',
        ]);

        $printer = new Printer()
            ->setPrinterName($request->printerName)
            ->setIppUri($request->ippUri)
            ->setCostA4Black($request->costA4Black)
            ->setCostA4Colour($request->costA4Colour)
            ->setCostA3Black($request->costA3Black)
            ->setCostA3Colour($request->costA3Colour);

        $this->printerRepository->save($printer);

        return redirect(route('printing.index'));
    }

    public function editPrinter(Printer $printer)
    {
        return view('printing.edit')
            ->with('printer', $printer);
    }

    public function submitEditPrinter(Request $request, Printer $printer)
    {
        $request->validate([
            'printerName' => 'required|string|max:255',
            'ippUri' => 'required|string|max:255',
            'costA4Black' => 'required|int|min:0',
            'costA4Colour' => 'required|int|min:0',
            'costA3Black' => 'required|int|min:0',
            'costA3Colour' => 'required|int|min:0',
        ]);

        $printer->setPrinterName($request->printerName)
                ->setIppUri($request->ippUri)
                ->setCostA4Black($request->costA4Black)
                ->setCostA4Colour($request->costA4Colour)
                ->setCostA3Black($request->costA3Black)
                ->setCostA3Colour($request->costA3Colour);

        $this->printerRepository->save($printer);

        return redirect(route('printing.index'));
    }

}
