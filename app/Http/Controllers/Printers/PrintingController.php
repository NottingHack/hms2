<?php

namespace App\Http\Controllers\Printers;

use App\Http\Controllers\Controller;
use HMS\Entities\Printers\Printer;
use HMS\Repositories\PermissionRepository;
use HMS\Repositories\Printers\PrinterJobRepository;
use HMS\Repositories\Printers\PrinterRepository;
use HMS\Repositories\RoleRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use obray\ipp\Printer as IPPPrinter;
use LaravelDoctrine\ACL\Permissions\Permission;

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
     * @var PermissionRepository
     */
    protected $permissionRepository;

    /**
     * @var RoleRepository
     */
    protected $roleRepository;

    /**
     * Create a new controller instance.
     *
     * @param PrinterRepository $printerRepository
     * @param PrinterJobRepository $printerJobRepository
     * @param PermissionRepository $permissionRepository
     * @param RoleRepository $roleRepository
     */
    public function __construct(
        PrinterRepository $printerRepository,
        PrinterJobRepository $printerJobRepository,
        PermissionRepository $permissionRepository,
        RoleRepository $roleRepository
    )
    {
        $this->printerRepository = $printerRepository;
        $this->printerJobRepository = $printerJobRepository;
        $this->permissionRepository = $permissionRepository;
        $this->roleRepository = $roleRepository;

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

    /**
     * Show the add printer form.
     *
     * @return \Illuminate\Http\Response
     */
    public function addPrinter()
    {
        $printer = new Printer();
        $roles = $this->roleRepository->findAll();

        return view('printing.create')
            ->with([
                'printer' => $printer,
                'roles' => $roles,
                'canPrint' => null,
            ]);
    }

    /**
     * Save a new printer.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function submitAddPrinter(Request $request)
    {
        $request->validate([
            'printerName' => 'required|string|max:255',
            'ippUri' => 'required|string|max:255',
            'costA4Black' => 'required|int|min:0',
            'costA4Colour' => 'required|int|min:0',
            'costA3Black' => 'required|int|min:0',
            'costA3Colour' => 'required|int|min:0',
            'permissionName' => 'string|required|lowercase|max:32',
            'printRoles' => 'required|sometimes|array|nullable',
        ]);

        $printer = new Printer()
            ->setPrinterName($request->printerName)
            ->setIppUri($request->ippUri)
            ->setCostA4Black($request->costA4Black)
            ->setCostA4Colour($request->costA4Colour)
            ->setCostA3Black($request->costA3Black)
            ->setCostA3Colour($request->costA3Colour)
            ->setPermissionName($request->permissionName);

        $this->printerRepository->save($printer);

        $printRole = new Permission('printers.' . $printer->getPermissionName() . '.print');
        $this->permissionRepository->save($printRole);

        $roles = $this->roleRepository->findAll();
        foreach ($roles as $role) {
            if (isset($request->printRoles) && in_array($role->getName(), $request->printRoles)) {
                $role->addPermission($printRole);
            } else {
                $role->removePermission($printRole);
            }

            $this->roleRepository->save($role);
        }

        return redirect(route('printing.index'));
    }

    /**
     * Show the form to update a printer.
     *
     * @param Printer $printer
     *
     * @return \Illuminate\Http\Response
     */
    public function editPrinter(Printer $printer)
    {
        $roles = $this->roleRepository->findAll();
        $canPrint = $this->permissionRepository->findOneByName('printers.' . $printer->getPermissionName() . '.print');

        return view('printing.edit')
            ->with([
                'printer' => $printer,
                'roles' => $roles,
                'canPrint' => $canPrint,
            ]);
    }

    /**
     * Save changes to a printer.
     *
     * @param Request $request
     * @param Printer $printer
     *
     * @return \Illuminate\Http\Response
     */
    public function submitEditPrinter(Request $request, Printer $printer)
    {
        $request->validate([
            'printerName' => 'required|string|max:255',
            'ippUri' => 'required|string|max:255',
            'costA4Black' => 'required|int|min:0',
            'costA4Colour' => 'required|int|min:0',
            'costA3Black' => 'required|int|min:0',
            'costA3Colour' => 'required|int|min:0',
            'printRoles' => 'required|sometimes|array|nullable',
        ]);

        $printer->setPrinterName($request->printerName)
                ->setIppUri($request->ippUri)
                ->setCostA4Black($request->costA4Black)
                ->setCostA4Colour($request->costA4Colour)
                ->setCostA3Black($request->costA3Black)
                ->setCostA3Colour($request->costA3Colour);
        $this->printerRepository->save($printer);

        $printRole = $this->permissionRepository->findOneByName('printers.' . $printer->getPermissionName() . '.print');
        $roles = $this->roleRepository->findAll();
        foreach ($roles as $role) {
            if (isset($request->printRoles) && in_array($role->getName(), $request->printRoles)) {
                $role->addPermission($printRole);
            } else {
                $role->removePermission($printRole);
            }

            $this->roleRepository->save($role);
        }

        return redirect(route('printing.index'));
    }

}
