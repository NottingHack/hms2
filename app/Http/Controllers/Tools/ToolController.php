<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Notifications\Tools\ToolMaintenanceLogged;
use Carbon\Carbon;
use HMS\Entities\Tools\MaintenanceLogEntry;
use HMS\Entities\Tools\Tool;
use HMS\Entities\User;
use HMS\Factories\Tools\UsageFactory;
use HMS\Repositories\RoleRepository;
use HMS\Repositories\RoleUpdateRepository;
use HMS\Repositories\Tools\BookingRepository;
use HMS\Repositories\Tools\MaintenanceLogEntryRepository;
use HMS\Repositories\Tools\ToolRepository;
use HMS\Repositories\Tools\UsageRepository;
use HMS\Repositories\UserRepository;
use HMS\Tools\ToolManager;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ToolController extends Controller
{
    /**
     * @var ToolRepository
     */
    protected $toolRepository;

    /**
     * @var ToolManager
     */
    protected $toolManager;

    /**
     * @var BookingRepository
     */
    protected $bookingRepository;

    /**
     * @var UserRepository
     */
    protected $userRepository;

    /**
     * @var RoleRepository
     */
    protected $roleRepository;

    /**
     * @var RoleUpdateRepository
     */
    protected $roleUpdateRepository;

    /**
     * @var MaintenanceLogEntryRepository
     */
    protected $maintenanceLogEntryRepository;

    /**
     * @var UsageRepository
     */
    protected $usageRepository;

    /**
     * @var UsageFactory
     */
    protected $usageFactory;

    /**
     * Create a new controller instance.
     *
     * @param ToolRepository    $toolRepository
     * @param ToolManager       $toolManager
     * @param BookingRepository $bookingRepository
     * @param UserRepository $userRepository
     * @param RoleRepository $roleRepository
     * @param RoleUpdateRepository $roleUpdateRepository
     * @param UsageRepository $usageRepository
     * @param MaintenanceLogEntryRepository $maintenanceLogEntryRepository
     * @param UsageFactory $usageFactory
     */
    public function __construct(
        ToolRepository $toolRepository,
        ToolManager $toolManager,
        BookingRepository $bookingRepository,
        UserRepository $userRepository,
        RoleRepository $roleRepository,
        RoleUpdateRepository $roleUpdateRepository,
        UsageRepository $usageRepository,
        MaintenanceLogEntryRepository $maintenanceLogEntryRepository,
        UsageFactory $usageFactory
    ) {
        $this->toolRepository = $toolRepository;
        $this->toolManager = $toolManager;
        $this->bookingRepository = $bookingRepository;
        $this->userRepository = $userRepository;
        $this->roleRepository = $roleRepository;
        $this->roleUpdateRepository = $roleUpdateRepository;
        $this->usageRepository = $usageRepository;
        $this->maintenanceLogEntryRepository = $maintenanceLogEntryRepository;
        $this->usageFactory = $usageFactory;

        $this->middleware('feature:tools');
        $this->middleware('can:tools.view')->only(['index', 'show']);
        $this->middleware('can:tools.create')->only(['create', 'store']);
        $this->middleware('can:tools.edit')->only(['edit', 'update']);
        $this->middleware('can:tools.destroy')->only(['destroy']);
        $this->middleware('can:tools.addFreeTime')->only(['addFreeTime']);
    }

    /**
     * Display a listing of the resource.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $tools = $this->toolRepository->findAll();
        $includeHidden = isset($request->includeHidden) && $request->includeHidden === 'true';

        $nextBookings = [];
        foreach ($tools as $tool) {
            $nextBookings[$tool->getId()] = $this->bookingRepository->nextForTool($tool);
        }

        $teams = collect($this->roleRepository->findAllTeams())->mapWithKeys(
            fn ($team) => [$team->getName() => $team]
        );

        if (! $includeHidden) {
            $tools = collect($tools)->filter(
                fn ($tool) => ! $tool->isHidden()
            );
        }

        $tools = collect($tools)->groupBy(
            fn ($tool) => $tool->getResponsibleTeam() ? $tool->getResponsibleTeam()->getName() : null
        );

        return view('tools.tool.index')
            ->with([
                'toolsByTeam' => $tools,
                'teams' => $teams,
                'nextBookings' => $nextBookings,
                'includeHidden' => $includeHidden,
            ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('tools.tool.create')
            ->with('teams', $this->roleRepository->findAllTeams());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'toolName' => 'required|string|max:20|unique:HMS\Entities\Tools\Tool,name',
            'displayName' => 'required|string|max:100',
            'restricted' => 'sometimes|required',
            'cost' => 'required|integer|min:0',
            'bookingLength' => 'required|integer|min:0',
            'lengthMax' => 'required|integer|min:0',
            'bookingsMax' => 'required|integer|min:1',
            'hidden' => 'sometimes|required',
            'responsibleTeam' => 'sometimes|nullable',
            'link' => 'sometimes|nullable|url',
        ]);

        $tool = $this->toolManager->create(
            $request->toolName,
            $request->displayName,
            isset($request->restricted) ? true : false,
            $request->cost,
            $request->bookingLength,
            $request->lengthMax,
            $request->bookingsMax,
            isset($request->responsibleTeam) ? $this->roleRepository->findOneByName($request->responsibleTeam) : null,
            $request->link,
            isset($request->hidden) ? true : false,
        );
        flash('Tool \'' . $tool->getName() . '\' created.')->success();

        return redirect()->route('tools.show', ['tool' => $tool->getId()]);
    }

    /**
     * Display the specified resource.
     *
     * @param Tool $tool
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Tool $tool)
    {
        return view('tools.tool.show')->with('tool', $tool);
    }

    /**
     * Show usage for a specific tool.
     * Visible to those who can edit all tools, and the specific tool maintainer.
     *
     * @param Request $request
     * @param Tool $tool
     *
     * @return \Illuminate\Http\Response
     */
    public function showUsage(Request $request, Tool $tool)
    {
        if (Gate::none([
            'tools.edit',
            'tools.' . $tool->getPermissionName() . '.maintain',
        ])) {
            throw new AuthorizationException('This action is unauthorized.');
        }

        $validatedData = $request->validate([
            'startDate' => 'required_with:endDate|date_format:Y-m-d',
            'endDate' => 'required_with:startDate|date_format:Y-m-d',
        ]);

        if (array_key_exists('startDate', $validatedData)) {
            $startDate = new Carbon($validatedData['startDate']);
            $startDate->startOfDay();
            $endDate = new Carbon($validatedData['endDate']);
            $endDate->endOfDay();
        } else {
            $startDate = Carbon::now()->subDays(7);
            $endDate = Carbon::now()->endOfDay();
        }

        $usage = $this->usageRepository->findByToolBetween($tool, $startDate, $endDate);

        return view('tools.tool.usage')
            ->with('tool', $tool)
            ->with('usage', $usage)
            ->with('startDate', $startDate)
            ->with('endDate', $endDate);
    }

    /**
     * Display the specified resource.
     *
     * @param Tool $tool
     * @param string $grantType
     *
     * @return \Illuminate\Http\Response
     *
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function showUsersForGrant(Tool $tool, string $grantType)
    {
        // complex permission checking based on the grantType
        if ($grantType == ToolManager::MAINTAINER) {
            if (Gate::none([
                'tools.maintainer.grant',
                'tools.' . $tool->getPermissionName() . '.maintain',
            ])) {
                throw new AuthorizationException('This action is unauthorized.');
            }
        } elseif ($grantType == ToolManager::INDUCTOR) {
            if (Gate::none([
                'tools.' . $tool->getPermissionName() . '.maintain',
                'tools.inductor.grant',
                'tools.' . $tool->getPermissionName() . '.induct',
            ])) {
                throw new AuthorizationException('This action is unauthorized.');
            }
        } elseif ($grantType == ToolManager::USER) {
            Gate::authorize('tools.user.grant');
        } else {
            // should never get here
            throw new AuthorizationException('This action is unauthorized.');
        }

        $roleName = 'tools.' . $tool->getPermissionName() . '.' . strtolower($grantType);
        $role = $this->roleRepository->findOneByName($roleName);
        $users = $this->userRepository->paginateUsersWithRole($role);

        $toolUsers = [];
        // find the RoleUpdate for when the user was granted this persmision
        foreach ($users as $user) {
            $roleUpdate = $this->roleUpdateRepository->findLatestRoleAddedByUser($role, $user);
            $toolUsers[] = [
                $user,
                $roleUpdate,
            ];
        }

        return view('tools.tool.show_users')
            ->with('tool', $tool)
            ->with('grantType', $grantType)
            ->with('role', $role)
            ->with('users', $users)
            ->with('toolUsers', $toolUsers);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Tool $tool
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Tool $tool)
    {
        return view('tools.tool.edit')
            ->with([
                'tool' => $tool,
                'teams' => $this->roleRepository->findAllTeams(),
            ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param Tool $tool
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tool $tool)
    {
        $this->validate($request, [
            'toolName' => 'required|string|max:20|unique:HMS\Entities\Tools\Tool,name,' . $tool->getId(),
            'displayName' => 'required|string|max:100',
            'restricted' => 'sometimes|required',
            'cost' => 'required|integer|min:0',
            'bookingLength' => 'required|integer|min:0',
            'lengthMax' => 'required|integer|min:0',
            'bookingsMax' => 'required|integer|min:1',
            'hidden' => 'sometimes|required',
            'responsibleTeam' => 'sometimes|nullable|string',
            'link' => 'sometimes|nullable|url',
        ]);

        $this->toolManager->update($tool, $request->all());
        flash('Tool \'' . $tool->getName() . '\' updated.')->success();

        return redirect()->route('tools.show', ['tool' => $tool->getId()]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Tool $tool
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Tool $tool)
    {
        $this->toolManager->removeTool($tool);
        flash('Tool \'' . $tool->getName() . '\' removed.')->success();

        return redirect()->route('tools.index');
    }

    /**
     * Grant access to a Tool.
     *
     * @param Request $request
     * @param Tool $tool
     *
     * @return \Illuminate\Http\Response
     *
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function grant(Request $request, Tool $tool)
    {
        $validatedData = $request->validate([
            'grantType' => [
                'required',
                Rule::in(array_keys(ToolManager::GRANT_STRINGS)),
            ],
            'user_id' => 'required|exists:HMS\Entities\User,id',
        ]);

        // complex permission checking based on the grantType
        if ($validatedData['grantType'] == ToolManager::MAINTAINER) {
            Gate::authorize('tools.maintainer.grant');
        } elseif ($validatedData['grantType'] == ToolManager::INDUCTOR) {
            if (Gate::none([
                'tools.inductor.grant',
                'tools.' . $tool->getPermissionName() . '.inductor.grant',
            ])) {
                throw new AuthorizationException('This action is unauthorized.');
            }
        } elseif ($validatedData['grantType'] == ToolManager::USER) {
            Gate::authorize('tools.user.grant');
        } else {
            // should never get here
            throw new AuthorizationException('This action is unauthorized.');
        }

        $user = $this->userRepository->findOneById($validatedData['user_id']);
        $message = $this->toolManager->grant($tool, $validatedData['grantType'], $user);

        flash($message);

        return redirect()->back();
    }

    /**
     * Revoke access to a Tool.
     *
     * @param Tool $tool
     * @param string $grantType
     * @param User $user
     *
     * @return \Illuminate\Http\Response
     *
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function revoke(Tool $tool, string $grantType, User $user)
    {
        // complex permission checking based on the grantType
        if ($grantType == ToolManager::MAINTAINER) {
            Gate::authorize('tools.maintainer.grant');
        } elseif ($grantType == ToolManager::INDUCTOR) {
            if (Gate::none([
                'tools.inductor.grant',
                'tools.' . $tool->getPermissionName() . '.inductor.grant',
            ])) {
                throw new AuthorizationException('This action is unauthorized.');
            }
        } elseif ($grantType == ToolManager::USER) {
            Gate::authorize('tools.user.grant');
        } else {
            // should never get here
            throw new AuthorizationException('This action is unauthorized.');
        }

        $message = $this->toolManager->revoke($tool, $grantType, $user);

        flash($message);

        return redirect()->back();
    }

    /**
     * Add Free/pledge time for a user.
     *
     * @param Tool $tool
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function addFreeTime(Tool $tool, Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|exists:HMS\Entities\User,id',
            'hours' => 'nullable|integer',
            'minutes' => 'nullable|integer',
        ]);

        $user = $this->userRepository->findOneById($validatedData['user_id']);

        $duration = -1 * ($validatedData['hours'] * 3600 + $validatedData['minutes'] * 60);

        $usage = $this->usageFactory->createFreeTime($tool, $user, $duration);
        $this->usageRepository->save($usage);

        flash('Free time added')->success();

        return redirect()->back();
    }

    /**
     * Tool maintenance log.
     *
     * @param Tool $tool
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function maintenance(Tool $tool, Request $request)
    {
        if (Gate::none([
            'tools.edit',
            'tools.' . $tool->getPermissionName() . '.maintain',
        ])) {
            throw new AuthorizationException('You are not a maintainer... yet?.');
        }

        $maintenance = $this->maintenanceLogEntryRepository->paginateForTool($tool);

        return view('tools.tool.maintenance')
            ->with([
                'tool' => $tool,
                'maintenance' => $maintenance,
            ]);
    }

    /**
     * Add a log entry to the tool's maintenance.
     *
     * @param Tool $tool
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function addMaintenanceEntry(Tool $tool, Request $request)
    {
        if (Gate::none([
            'tools.edit',
            'tools.' . $tool->getPermissionName() . '.maintain',
        ])) {
            throw new AuthorizationException('You are not a maintainer... yet?.');
        }

        $this->validate($request, [
            'date' => 'required|date',
            'comment' => 'required|string',
        ]);

        $maintenanceLogEntry = new MaintenanceLogEntry();
        $maintenanceLogEntry
            ->setDate(new Carbon($request->date))
            ->setComment($request->comment)
            ->setMaintainer(Auth::user())
            ->setTool($tool);

        $this->maintenanceLogEntryRepository->save($maintenanceLogEntry);

        if ($tool->getResponsibleTeam()) {
            $tool->getResponsibleTeam()->notify(new ToolMaintenanceLogged($tool, $maintenanceLogEntry));
        }

        return redirect()->route('tools.maintenance', ['tool' => $tool->getId()]);
    }
}
