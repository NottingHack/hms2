<?php

namespace HMS\Entities\Tools;

use Carbon\Carbon;
use HMS\Entities\Tools\Tool;
use HMS\Entities\User;

class MaintenanceLogEntry
{
    /**
     * @var int
     */
    protected $id;

    /**
     * @var Tool
     */
    protected $tool;

    /**
     * @var User
     */
    protected $maintainer;

    /**
     * @var string
     */
    protected $comment;

    /**
     * @var Carbon
     */
    protected $date;

    /**
     * Gets the maintenance log entry id.
     *
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Get the tool associated with this maintenance entry.
     *
     * @return Tool
     */
    public function getTool()
    {
        return $this->tool;
    }

    /**
     * @param Tool $tool
     *
     * @return self
     */
    public function setTool(Tool $tool)
    {
        $this->tool = $tool;

        return $this;
    }

    /**
     * Gets the user who added the maintenance entry.
     *
     * @return User
     */
    public function getMaintainer()
    {
        return $this->maintainer;
    }

    /**
     * Sets the user who added the maintenance entry.
     *
     * @param User $maintainer
     *
     * @return self
     */
    public function setMaintainer(User $maintainer)
    {
        $this->maintainer = $maintainer;

        return $this;
    }

    /**
     * Gets the maintenance log entry comment.
     *
     * @return string
     */
    public function getComment()
    {
        return $this->comment;
    }

    /**
     * Sets the maintenance log entry comment.
     *
     * @param string $comment
     *
     * @return self
     */
    public function setComment(string $comment)
    {
        $this->comment = $comment;

        return $this;
    }

    /**
     * Gets the date of the maintenance.
     *
     * @return Carbon
     */
    public function getDate()
    {
        return $this->date;
    }

    /**
     * Sets the date of the maintenance.
     *
     * @param Carbon $date
     *
     * @return self
     */
    public function setDate(Carbon $date)
    {
        $this->date = $date;

        return $this;
    }

}
