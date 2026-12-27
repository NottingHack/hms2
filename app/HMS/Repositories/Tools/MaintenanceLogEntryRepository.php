<?php

namespace HMS\Repositories\Tools;

use Carbon\Carbon;
use HMS\Entities\Tools\MaintenanceLogEntry;
use HMS\Entities\Tools\Tool;
use HMS\Entities\User;

interface MaintenanceLogEntryRepository
{
    /**
     * Find all maintenance for a tool.
     *
     * @param Tool $tool
     *
     * @return MaintenanceLogEntry[]
     */
    public function findByTool(Tool $tool);

    /**
     * Paginates all forms.
     *
     * @param Tool $tool
     * @param int $perPage = 15
     * @param string $pageName = 'page'
     *
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function paginateForTool(Tool $tool, $perPage = 15, $pageName = 'page');

    /**
     * Save maintenance log entry to the DB.
     *
     * @param MaintenanceLogEntry $maintenanceLogEntry
     */
    public function save(MaintenanceLogEntry $maintenanceLogEntry);
}
