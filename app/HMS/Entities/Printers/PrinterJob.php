<?php

namespace HMS\Entities\Printers;

use Carbon\Carbon;
use HMS\Traits\Entities\Timestampable;
use HMS\Entities\User;
use Illuminate\Support\Str;

class PrinterJob
{
    use Timestampable;

    /**
     * @var int
     */
    protected $jobId;

    protected $user;

    protected $printer;

    protected $ippJobId;

    protected $status;

    protected $jobName;

    protected $pagesA4Black;
    protected $pagesA4Colour;
    protected $pagesA3Black;
    protected $pagesA3Colour;

    protected $deletedAt;

    protected $updatedAt;

    protected $createdAt;

    public function __construct($printer)
    {
        $this->printer = $printer;

        $this->pagesA4Black = 0;
        $this->pagesA4Colour = 0;
        $this->pagesA3Black = 0;
        $this->pagesA3Colour = 0;
    }

    public function getJobId()
    {
        return $this->jobId;
    }

    public function getUser()
    {
        return $this->user;
    }

    public function setUser($user)
    {
        $this->user = $user;

        return $this;
    }

    public function getPrinter()
    {
        return $this->printer;
    }

    public function setPrinter(Printer $printer)
    {
        $this->printer = $printer;

        return $this;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getStatusString(): string
    {
        return PrinterJobStatus::TYPE_STRINGS[$this->status];
    }

    public function setStatus(int $status)
    {
        $this->status = $status;

        return $this;
    }

    public function getJobName()
    {
        return $this->jobName;
    }

    public function setJobName($jobName)
    {
        $this->jobName = $jobName;

        return $this;
    }

    public function getIppJobId()
    {
        return $this->ippJobId;
    }

    public function setIppJobId($ippJobId)
    {
        $this->ippJobId = $ippJobId;

        return $this;
    }

    public function setPagesA4Black($pages)
    {
        $this->pagesA4Black = $pages;

        return $this;
    }

    public function getPagesA4Black()
    {
        return $this->pagesA4Black;
    }

    public function setPagesA4Colour($pages)
    {
        $this->pagesA4Colour = $pages;

        return $this;
    }

    public function getPagesA4Colour()
    {
        return $this->pagesA4Colour;
    }

    public function setPagesA3Black($pages)
    {
        $this->pagesA3Black = $pages;

        return $this;
    }

    public function getPagesA3Black()
    {
        return $this->pagesA3Black;
    }

    public function setPagesA3Colour($pages)
    {
        $this->pagesA3Colour = $pages;

        return $this;
    }

    public function getPagesA3Colour()
    {
        return $this->pagesA3Colour;
    }

    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    public function __toString()
    {
        $string = 'Job';
        if ($this->jobName) {
            $string = 'Job [' . Str::limit($this->jobName, 10) . ']';
        }
        $string .= ' to [' . $this->printer->getPrinterName() . '] (';

        $pageStrings = [];

        if ($this->pagesA4Black) $pageStrings[] = $this->pagesA4Black . ' x A4 B/W';
        if ($this->pagesA4Colour) $pageStrings[] = $this->pagesA4Colour . ' x A4 Colour';
        if ($this->pagesA3Black) $pageStrings[] .= $this->pagesA3Black . ' x A3 B/W';
        if ($this->pagesA3Colour) $pageStrings[] .= $this->pagesA3Colour . ' x A3 Colour';

        $string .= implode(', ', $pageStrings);

        $string .= ')';

        return $string;
    }

    public function getCost()
    {
        return ($this->pagesA4Black * $this->printer->getCostA4Black()) +
               ($this->pagesA4Colour * $this->printer->getCostA4Colour()) +
               ($this->pagesA3Black * $this->printer->getCostA3Black()) +
               ($this->pagesA3Colour * $this->printer->getCostA3Colour());
    }

    public function getIppJobAttributes()
    {
        $curlOptions = config('hms.printers.ipp.curlOptions');

        $ippJob = new \obray\ipp\Job(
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
