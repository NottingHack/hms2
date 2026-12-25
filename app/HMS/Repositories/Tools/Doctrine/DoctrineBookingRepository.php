<?php

namespace HMS\Repositories\Tools\Doctrine;

use Carbon\Carbon;
use Doctrine\Common\Collections\Criteria;
use Doctrine\Common\Collections\Order;
use Doctrine\ORM\EntityRepository;
use HMS\Entities\Tools\Booking;
use HMS\Entities\Tools\BookingType;
use HMS\Entities\Tools\Tool;
use HMS\Entities\User;
use HMS\Repositories\Tools\BookingRepository;

class DoctrineBookingRepository extends EntityRepository implements BookingRepository
{
    /**
     * Get the current booking for a tool.
     *
     * @param Tool $tool
     *
     * @return null|Booking
     */
    public function currentForTool(Tool $tool)
    {
        $now = Carbon::now();

        $expr = Criteria::expr();
        $criteria = Criteria::create()
            ->where(
                $expr->andX(
                    $expr->lte('start', $now),
                    $expr->gte('end', $now),
                    $expr->eq('tool', $tool)
                )
            )
            ->orderBy(['start' => Order::Ascending])
            ->setMaxResults(1);

        $results = $this->matching($criteria);

        return $results->isEmpty() ? null : $results->first();
    }

    /**
     * Get the next booking for a tool.
     *
     * @param Tool $tool
     *
     * @return null|Booking
     */
    public function nextForTool(Tool $tool)
    {
        $now = Carbon::now();

        $expr = Criteria::expr();
        $criteria = Criteria::create()
            ->where(
                $expr->andX(
                    $expr->gte('start', $now),
                    $expr->eq('tool', $tool)
                )
            )
            ->orderBy(['start' => Order::Ascending])
            ->setMaxResults(1);

        $results = $this->matching($criteria);

        return $results->isEmpty() ? null : $results->first();
    }

    /**
     * Check for any Bookings that would clash with a given start and end time.
     *
     * @param Tool $tool
     * @param Carbon $start
     * @param Carbon $end
     *
     * @return Booking[]
     */
    public function checkForClashByTool(Tool $tool, Carbon $start, Carbon $end)
    {
        $expr = Criteria::expr();
        $criteria = Criteria::create()
            ->where($expr->eq('tool', $tool))
            ->andWhere(
                $expr->orX(
                    $expr->andX(
                        $expr->lte('start', $start),
                        $expr->gt('end', $start)
                    ),
                    $expr->andX(
                        $expr->lt('start', $end),
                        $expr->gte('end', $end)
                    ),
                    $expr->andX(
                        $expr->gt('start', $start),
                        $expr->lt('start', $end)
                    )
                )
            )
            ->orderBy(['start' => Order::Ascending]);

        return $this->matching($criteria)->toArray();
    }

    /**
     * @param Tool $tool
     *
     * @return Booking[]
     */
    public function findByTool(Tool $tool)
    {
        return parent::findByTool($tool, ['start' => 'ASC']);
    }

    /**
     * @param Tool $tool
     * @param User $user
     *
     * @return Booking[]
     */
    public function findByToolAndUser(Tool $tool, User $user)
    {
        return parent::findBy(['tool' => $tool, 'user' => $user], ['start' => 'ASC']);
    }

    /**
     * Count future normal bookings for a User on a given Tool.
     *
     * @param Tool $tool
     * @param User $user
     *
     * @return int
     */
    public function countNormalByToolAndUser(Tool $tool, User $user)
    {
        $now = Carbon::now();

        $expr = Criteria::expr();
        $criteria = Criteria::create()
            ->where(
                $expr->andX(
                    $expr->eq('tool', $tool),
                    $expr->eq('user', $user),
                    $expr->eq('type', BookingType::NORMAL),
                    $expr->gte('end', $now)
                )
            )
            ->orderBy(['start' => Order::Ascending]);

        // return $this->count($criteria); // cant do this https://github.com/doctrine/orm/issues/7523
        return $this->matching($criteria)->count(); // however this actually does the count on the db side
    }

    /**
     * @param Tool $tool
     * @param Carbon $start
     * @param Carbon $end
     *
     * @return Booking[]
     */
    public function findByToolBetween(Tool $tool, Carbon $start, Carbon $end)
    {
        $q = parent::createQueryBuilder('booking');

        $expr = $q->expr();
        $q = $q->where($expr->between('booking.start', ':start', ':end'))
            ->orWhere($expr->between('booking.end', ':start', ':end'))
            ->orWhere(
                $expr->andX(
                    $expr->lte('booking.start', ':start'),
                    $expr->gte('booking.end', ':end')
                )
            )
            ->andWhere('booking.tool = :tool_id')
            ->orderBy('booking.start', 'ASC');

        $q = $q->setParameter('tool_id', $tool->getId())
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery();

        return $q->getResult();
    }

    /**
     * @param Tool $tool
     * @param Carbon $day
     *
     * @return Booking[]
     */
    public function findByToolForDay(Tool $tool, Carbon $day)
    {
        $start = $day->copy()->startOfDay();
        $end = $day->copy()->endOfDay();

        return $this->findByToolBetween($tool, $start, $end);
    }

    /**
     * @param Tool $tool
     * @param Carbon $week
     *
     * @return Booking[]
     */
    public function findByToolForWeek(Tool $tool, Carbon $week)
    {
        $start = $week->copy()->startOfWeek();
        $end = $week->copy()->endOfWeek();

        return $this->findByToolBetween($tool, $start, $end);
    }

    /**
     * @param Tool $tool
     * @param Carbon $month
     *
     * @return Booking[]
     */
    public function findByToolForMonth(Tool $tool, Carbon $month)
    {
        $start = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();

        return $this->findByToolBetween($tool, $start, $end);
    }

    /**
     * @param Tool $tool
     *
     * @return Booking[]
     */
    public function findByToolForThisWeek(Tool $tool)
    {
        $week = Carbon::now('Europe/London');

        return $this->findByToolForWeek($tool, $week);
    }

    /**
     * @param Tool $tool
     *
     * @return Booking[]
     */
    public function findNormalByTool(Tool $tool)
    {
        return parent::findBy(['tool' => $tool, 'type' => BookingType::NORMAL], ['start' => 'ASC']);
    }

    /**
     * @param Tool $tool
     *
     * @return Booking[]
     */
    public function findInductionByTool(Tool $tool)
    {
        return parent::findBy(['tool' => $tool, 'type' => BookingType::INDUCTION], ['start' => 'ASC']);
    }

    /**
     * @param Tool $tool
     *
     * @return Booking[]
     */
    public function findMaintenanceByTool(Tool $tool)
    {
        return parent::findBy(['tool' => $tool, 'type' => BookingType::MAINTENANCE], ['start' => 'ASC']);
    }

    /**
     * Find bookings for a given user that are either now or in the futuer no matter the tool.
     *
     * @param User $user
     *
     * @return Booking[]
     */
    public function findFutureByUser(User $user)
    {
        $now = Carbon::now();

        $expr = Criteria::expr();
        $criteria = Criteria::create()
            ->where(
                $expr->andX(
                    $expr->eq('user', $user),
                    $expr->gte('end', $now)
                )
            )
            ->orderBy(['start' => Order::Ascending]);

        return $this->matching($criteria)->toArray();
    }

    /**
     * Save Booking to the DB.
     *
     * @param Booking $booking
     */
    public function save(Booking $booking)
    {
        $this->getEntityManager()->persist($booking);
        $this->getEntityManager()->flush();
    }

    /**
     * Remove a Booking.
     *
     * @param Booking $booking
     */
    public function remove(Booking $booking)
    {
        $this->getEntityManager()->remove($booking);
        $this->getEntityManager()->flush();
    }
}
