<?php

namespace App\Http\Controllers\Governance;

use App\Http\Controllers\Controller;
use App\Jobs\Governance\EmailRegisterOfMembersJob;
use HMS\Repositories\Governance\RegisterOfMembersRepository;
use Illuminate\Support\Facades\Auth;

class RegisterOfMembersController extends Controller
{
    public function __construct(
        protected RegisterOfMembersRepository $registerOfMembersRepository
    ) {
        $this->middleware('can:governance.registerOfMembers.view');
    }

    public function index()
    {
        $registerOfMembers = $this->registerOfMembersRepository->paginateAll();

        return view('governance.registerOfMembers.index')
            ->with(['registerOfMembers' => $registerOfMembers]);
    }

    /**
     * Queue the register to be emailed as a PDF to the current user.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function pdf()
    {
        EmailRegisterOfMembersJob::dispatch(Auth::user());

        flash('The Register of Members PDF will be emailed to you shortly', 'success');

        return redirect()->route('governance.registerOfMembers.index');
    }
}
