<?php

namespace HMS\Entities\Phones;

use Carbon\Carbon;
use HMS\Entities\Phones\CallDispositionType;

class CallDataRecord
{
    /**
     * The record id.
     */
    protected $id;

    /**
     * The caller as dialed
     *
     * @var string|null
     */
    protected $source;

    /**
     * The recipient as dialed
     *
     * @var string|null
     */
    protected $destination;

    /**
     * The call disposition (answered / busy / etc)
     *
     * @var int
     */
    protected $disposition;

    /**
     * Call start date and time
     *
     * @var Carbon
     */
    protected $startDateTime;

    /**
     * Answered date and time
     *
     * @var Carbon|null
     */
    protected $answeredDateTime;

    /**
     * End date and time
     *
     * @var Carbon
     */
    protected $endDateTime;

    /**
     * Call duration
     *
     * @var int
     */
    protected $durationSeconds;

    /**
     * Billable seconds
     *
     * @var int
     */
    protected $billableSeconds;

    /**
     * Get the record id.
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Get the caller as dialed.
     *
     * @return string|null
     */
    public function getSource(): ?string
    {
        return $this->source;
    }

    /**
     * Set the caller as dialed.
     *
     * @param string|null $source
     *
     * @return self
     */
    public function setSource(?string $source): self
    {
        $this->source = $source;

        return $this;
    }

    /**
     * Get the recipient as dialed.
     *
     * @return string|null
     */
    public function getDestination(): ?string
    {
        return $this->destination;
    }

    /**
     * Set the recipient as dialed.
     *
     * @param string|null $destination
     *
     * @return self
     */
    public function setDestination(?string $destination): self
    {
        $this->destination = $destination;

        return $this;
    }

    /**
     * Get the call disposition.
     *
     * @return string
     */
    public function getDisposition(): string
    {
        return CallDispositionType::TYPE_STRINGS[$this->disposition];
    }

    /**
     * Set the call disposition.
     *
     * @param int $disposition
     *
     * @return self
     */
    public function setDisposition(int $disposition): self
    {
        $this->disposition = $disposition;

        return $this;
    }

    /**
     * Get the call start date and time.
     *
     * @return Carbon
     */
    public function getStartDateTime(): Carbon
    {
        return $this->startDateTime;
    }

    /**
     * Set the call start date and time.
     *
     * @param Carbon $startDateTime
     *
     * @return self
     */
    public function setStartDateTime(Carbon $startDateTime): self
    {
        $this->startDateTime = $startDateTime;

        return $this;
    }

    /**
     * Get the answered date and time.
     *
     * @return Carbon|null
     */
    public function getAnsweredDateTime(): ?Carbon
    {
        return $this->answeredDateTime;
    }

    /**
     * Set the answered date and time.
     *
     * @param Carbon|null $answeredDateTime
     *
     * @return self
     */
    public function setAnsweredDateTime(?Carbon $answeredDateTime): self
    {
        $this->answeredDateTime = $answeredDateTime;

        return $this;
    }

    /**
     * Get the call end date and time.
     *
     * @return Carbon
     */
    public function getEndDateTime(): Carbon
    {
        return $this->endDateTime;
    }

    /**
     * Set the call end date and time.
     *
     * @param Carbon $endDateTime
     *
     * @return self
     */
    public function setEndDateTime(Carbon $endDateTime): self
    {
        $this->endDateTime = $endDateTime;

        return $this;
    }

    /**
     * Get the call duration in seconds.
     *
     * @return int
     */
    public function getDurationSeconds(): int
    {
        return $this->durationSeconds;
    }

    /**
     * Set the call duration in seconds.
     *
     * @param int $durationSeconds
     *
     * @return self
     */
    public function setDurationSeconds(int $durationSeconds): self
    {
        $this->durationSeconds = $durationSeconds;

        return $this;
    }

    /**
     * Get the billable duration in seconds.
     *
     * @return int
     */
    public function getBillableSeconds(): int
    {
        return $this->billableSeconds;
    }

    /**
     * Set the billable duration in seconds.
     *
     * @param int $billableSeconds
     *
     * @return self
     */
    public function setBillableSeconds(int $billableSeconds): self
    {
        $this->billableSeconds = $billableSeconds;

        return $this;
    }
}
