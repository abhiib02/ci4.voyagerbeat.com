<?php

namespace App\Controllers;

use App\Models;

use App\Models\User;
use App\Models\Package;
use App\Models\Point;
use App\Models\Option;
use App\Models\Booking;
use App\Models\Coupon;
use App\Models\Job;
use Config\Services;

class DashboardController extends BaseController
{
    public array $data = [];
    public Package $PackageModel;
    public Option $OptionModel;
    public User $UserModel;
    public Coupon $CouponModel;
    public Point $PointModel;
    public Job $JobModel;
    public Booking $BookingModel;
    // public Category $CategoryModel;

    public function __construct()
    {
        $this->session = Services::session();
        $this->data['id'] = $this->session->get('id');
        $this->data['name'] = $this->session->get('name');
        $this->data['email'] = $this->session->get('email');
        $this->data['contact'] = $this->session->get('contact');
        $this->data['noindex'] = 1;
        $this->PointModel = new Point();
        $this->PackageModel = new Package();
        $this->OptionModel = new Option();
        $this->BookingModel = new Booking();
        $this->UserModel = new User();
        $this->CouponModel = new Coupon();
        $this->JobModel = new Job();
    }

    public function AutoDashboardRedirect()
    {
        $role = session()->get('role');
        switch ($role) {
            case '0':
                return redirect()->to('/account');
            case '1':
                return redirect()->to('/dashboard');
            case '2':
                return redirect()->to('/employee-dashboard');
            case '3':
                return redirect()->to('/manager-dashboard');
            default:
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }
    // ------------------- Pages -----------------------//
    protected function AdminPages(): array
    {
        return [
            ['link' => 'all-bookings', 'title' => 'Bookings', 'icon' => 'bx bx-calendar-check', 'mobile-visible' => 1],
            ['link' => 'departures', 'title' => 'Departures', 'icon' => 'bx bx-bus', 'mobile-visible' => 1],
            ['link' => 'packages-list', 'title' => 'Packages', 'icon' => 'bx bx-collection', 'mobile-visible' => 1],
            ['link' => 'package-create', 'title' => 'New Package', 'icon' => 'bx bx-plus', 'mobile-visible' => 0],
            ['link' => 'users-list', 'title' => 'Users', 'icon' => 'bx bx-group', 'mobile-visible' => 1],
            ['link' => 'role-changer', 'title' => 'Role Changer', 'icon' => 'bx bx-user-pin', 'mobile-visible' => 0],
            ['link' => 'points-giveaway', 'title' => 'Points Giveaway', 'icon' => 'bx bx-gift', 'mobile-visible' => 0],
            ['link' => 'coupons', 'title' => 'Coupons', 'icon' => 'bx bx-purchase-tag', 'mobile-visible' => 1],
            ['link' => 'option-list', 'title' => 'Options', 'icon' => 'bx  bx-slider-alt', 'mobile-visible' => 0],
            ['link' => 'jobs-list', 'title' => 'Jobs', 'icon' => 'bx bxs-user-account', 'mobile-visible' => 0],
            ['link' => 'booking-changes-log', 'title' => 'Booking Changes Log', 'icon' => 'bx bx-history', 'mobile-visible' => 1],
            ['link' => 'error-log', 'title' => 'Error Log', 'icon' => 'bx bx-error-circle', 'mobile-visible' => 1],
        ];
    }
    protected function EmployeePages(): array
    {
        return [
            ['link' => 'booking-list', 'title' => 'Booking List', 'icon' => 'bx bx-calendar-check', 'mobile-visible' => 1],

        ];
    }
    protected function ManagerPages(): array
    {
        return [
            ['link' => 'packages-list', 'title' => 'Packages', 'icon' => 'bx bx-collection', 'mobile-visible' => 1],
            ['link' => 'booking-list', 'title' => 'Booking List', 'icon' => 'bx bx-calendar-check', 'mobile-visible' => 1],
            ['link' => 'departures', 'title' => 'Departures', 'icon' => 'bx bx-bus', 'mobile-visible' => 1],
            ['link' => 'booking-changes-log', 'title' => 'Booking Changes Log', 'icon' => 'bx bx-history', 'mobile-visible' => 1],
        ];
    }
    protected function UserPages(): array
    {
        return [
            ['link' => 'bookings', 'title' => 'My Bookings', 'icon' => 'bx bx-calendar-check', 'mobile-visible' => 1],
            ['link' => 'you-as-travelbuddy', 'title' => 'You as Travel Buddy', 'icon' => 'bx bx-group', 'mobile-visible' => 1],
        ];
    }

    // ------------------- Pages -----------------------//

    private function activeStatuses(): array
    {
        return ['Pending', 'Complete', 'Complete_no_points'];
    }


    /*--------------------------------------------------
    ----------      Admin Pages ------------------------
    --------------------------------------------------*/
    public function AdminDashboard($pageName = null)
    {

        $pages = $this->AdminPages();

        $this->data['pagenames'] = $pages;
        $this->data['pagename']  = $pageName;

        if ($pageName !== null) {
            $validLinks = array_column($pages, 'link');
            if (!in_array($pageName, $validLinks, true)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
        }

        $this->data['todaydate'] = $this->request->getGet('start') ?? date('Y-m-d');
        $this->data['startdate'] = $this->request->getGet('start') ?? date('Y-m-01'); // Default to 1st of month if not provided
        $this->data['enddate']   = $this->request->getGet('end') ?? date('Y-m-t'); // Default to end of current month if not provided
        $this->data['month']     = $this->request->getGet('month') ?? date('m');
        $this->data['year']      = $this->request->getGet('year') ?? date('Y');


        match ($pageName) {
            'option-list'     => $this->data['Options'] = $this->OptionModel->getAllOptions(),
            'jobs-list'       => $this->data['Jobs'] = $this->JobModel->getAllJobs(),
            'packages-list'   => $this->loadPackagesList_Admin(),
            'package-create'  => $this->loadPackageCreate_Admin(),
            'users-list'      => $this->loadUsersList_Admin(),
            'all-bookings'    => $this->loadAllBookings_Admin(),
            'departures'      => $this->loadDepartures_Admin(),
            'points-giveaway' => $this->loadPointsGiveaway_Admin(),
            'coupons'         => $this->data['Coupons'] = $this->CouponModel->getAllCoupons(),
            default           => $this->loadOverview_Admin()
        };

        return $this->Render_Page_dashboard('/admin-dashboard', $this->data, 'admin');
    }

    private function loadPackagesList_Admin(): void
    {
        $hiddenPackages = $this->request->getGet('hidden');
        $this->data['Packages'] = ($hiddenPackages !== null) ?  $this->PackageModel->getAllHiddenPackagesForAdminDashboard() : $this->PackageModel->getAllPackagesForAdminDashboard();
        //$this->data['Packages'] = $this->PackageModel->getAllPackagesForAdminDashboard();
        $this->data['pager'] = $this->PackageModel->pager;
    }
    private function loadPackageCreate_Admin(): void
    {
        $this->data['UsedTags']   = $this->PackageModel->getAllDistinctTags();
        $this->data['UsedBadges'] = $this->PackageModel->getAllDistinctBadges();
        $this->data['Countries']  = $this->PackageModel->getAllDistinctCountry();
    }
    private function loadUsersList_Admin(): void
    {
        $this->data['Admins']    = $this->UserModel->getAllUserByRole(1);
        $this->data['Employees'] = $this->UserModel->getAllUserByRole(2);
        $this->data['Managers']  = $this->UserModel->getAllUserByRole(3);

        $customer_id = $this->request->getGet('customerID');
        $this->data['Customers'] = ($customer_id !== null) ?  $this->UserModel->getCustomerwithPoints($customer_id) : $this->UserModel->getAllCustomerswithPoints();
        $this->data['pager']     = $this->UserModel->pager;
    }
    private function loadAllBookings_Admin(): void
    {

        $employeeID  = $this->request->getGet('employee_id');
        $customer_id = $this->request->getGet('customer_id');
        $all         = $this->request->getGet('all');

        $this->data['pager'] = $this->BookingModel->pager;
        if ($customer_id !== null && $all !== null) {
            $this->data['Bookings'] = $this->BookingModel->getUserBookingsByUserID($customer_id);
            return;
        }
        if ($customer_id !== null) {
            $this->data['Bookings'] = $this->BookingModel->getBookingsByCustomerID($customer_id, $this->data['startdate'], $this->data['enddate']);
            return;
        }
        if ($employeeID !== null) {
            $this->data['Bookings'] = $this->BookingModel->getBookingsByEmployeeID($employeeID, $this->data['startdate'], $this->data['enddate']);
            return;
        }
        $this->data['Bookings'] = $this->BookingModel->getAllBookingsForAdminDashboard($this->data['startdate'], $this->data['enddate']);
    }
    private function loadDepartures_Admin(): void
    {
        $statuses = $this->activeStatuses();
        $this->data['Departures'] = $this->BookingModel->getBookingsByDepartureDates($this->data['todaydate'], $statuses);
    }
    private function loadPointsGiveaway_Admin(): void
    {
        $packageFilter = urldecode($this->request->getGet('package') ?? '');
        $dateFilter    = urldecode($this->request->getGet('date') ?? '');
        $notripsFilter = urldecode($this->request->getGet('notrips') ?? '');

        $this->data['Packages']  = $this->PackageModel->getAllPackagesForAdminDashboard();
        $this->data['Customers'] = $this->UserModel->getAllCustomerswith_Points_lastbooking_package($packageFilter, $dateFilter, $notripsFilter);
    }
    private function loadOverview_Admin(): void
    {
        $statuses = $this->activeStatuses();
        // Booking Counts
        $this->data['BookingsCount_Month'] = $this->BookingModel->getAllBookingsCountAdmin($this->data['month'], $this->data['year'], $statuses);

        // Booking Collection with total person
        $this->data['TotalPersons_Month'] = $this->BookingModel->getSumofColumn($this->data['month'], $this->data['year'], $statuses, 'adults');
        $this->data['TotalRevenue_Month'] = $this->BookingModel->getSumofColumn($this->data['month'], $this->data['year'], $statuses, 'total_package_cost');

        // Charts Data 
        $this->data['EmployeeBooking_Month'] = $this->BookingModel->getEmployeesBookingsCountwithPaxMonthAdmin($this->data['month'], $this->data['year'], $statuses);
        $this->data['Annual_Revenue']        = $this->BookingModel->getAnnualSalesRevenueAdmin($this->data['year'], $statuses);
        $this->data['Annual_Pax']            = $this->BookingModel->getAnnualPaxAdmin($this->data['year'], $statuses);
        $this->data['Annual_Booking']        = $this->BookingModel->getAnnualBookingsAdmin($this->data['year'], $statuses);
        $this->data['BookingCountByStatus']  = $this->BookingModel->getBookingsStatusCountsAdmin($this->data['month'], $this->data['year']);
        $this->data['BookingCountByHeard']   = $this->BookingModel->getAnnualBookingsHeardCountsAdmin($this->data['year']);
    }

    /*--------------------------------------------------
    ----------      Admin Pages END---------------------
    --------------------------------------------------*/


    /*--------------------------------------------------
    ----------      Employee Pages ---------------------
    --------------------------------------------------*/
    public function EmployeeDashboard($pageName = null)
    {
        $userID = (int) $this->data['id'];
        $this->data['User'] = $this->UserModel->getUserByID($userID);
        $pages = $this->EmployeePages();
        $this->data['pagenames'] = $pages;

        // If a pageName is passed, validate that it exists inside the 'link' column
        if ($pageName !== null) {
            $validLinks = array_column($pages, 'link');
            if (!in_array($pageName, $validLinks, true)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
        }

        $this->data['startdate'] = $this->request->getGet('start') ?? date('Y-m-01'); // Default to 1st of month if not provided
        $this->data['enddate']   = $this->request->getGet('end') ?? date('Y-m-t'); // Default to end of current month if not provided
        $this->data['month']     = $this->request->getGet('month') ?? date('m');
        $this->data['year']      = $this->request->getGet('year') ?? date('Y');
        $this->data['pagename']  = $pageName;


        match ($pageName) {
            'booking-list'    => $this->loadBookingList_Employee($userID),
            default           => $this->loadOverview_Employee($userID)
        };

        return $this->Render_Page_dashboard('employee-dashboard', $this->data, 'employee');
    }

    private function loadBookingList_Employee(int $userID): void
    {
        $this->data['Bookings'] = $this->BookingModel->getAllBookingsofAgentForDashboard($userID, $this->data['startdate'], $this->data['enddate']);
        $this->data['pager'] = $this->BookingModel->pager;
    }
    private function loadOverview_Employee(int $userID): void
    {
        $agentID = $userID;
        // Booking Counts
        $statuses = $this->activeStatuses();

        $this->data['BookingsCount_Month'] = $this->BookingModel->getAllBookingsCountofAgent($agentID, $this->data['month'], $this->data['year']);
        // Booking Collection with total person
        $this->data['TotalPersons_Month'] = $this->BookingModel->getSumofColumn($this->data['month'], $this->data['year'], $statuses, 'adults', $agentID,);
        $this->data['TotalRevenue_Month'] = $this->BookingModel->getSumofColumn($this->data['month'], $this->data['year'], $statuses, 'total_package_cost', $agentID,);
        // Charts Data  
        $this->data['Annual_Revenue'] = $this->BookingModel->getAnnualSalesRevenue($agentID, $this->data['year'], $statuses);
        $this->data['Annual_Pax'] = $this->BookingModel->getAnnualPax($agentID, $this->data['year'], $statuses);
        $this->data['Annual_Booking'] = $this->BookingModel->getAnnualBookings($agentID, $this->data['year'], $statuses);
        $this->data['BookingCountByStatus'] = $this->BookingModel->getBookingsStatusCounts($agentID, $this->data['month'], $this->data['year']);
        $this->data['BookingCountByHeard'] = $this->BookingModel->getAnnualBookingsHeardCountsAdmin($this->data['year']);
    }
    /*-------------------------------------------------
    ----------      Employee Pages End ----------------
    --------------------------------------------------*/


    /*-------------------------------------------------
    ----------      Manager Pages ---------------------
    --------------------------------------------------*/
    public function ManagerDashboard($pageName = null)
    {
        $userID = (int) $this->data['id'];
        $this->data['User'] = $this->UserModel->getUserByID($userID);
        $pages = $this->ManagerPages();
        $this->data['pagenames'] = $pages;
        $this->data['pagename'] = $pageName;

        // If a pageName is passed, validate that it exists inside the 'link' column
        if ($pageName !== null) {
            $validLinks = array_column($pages, 'link');
            if (!in_array($pageName, $validLinks, true)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
        }
        $this->data['todaydate'] = $this->request->getGet('start') ?? date('Y-m-d');
        $this->data['startdate'] = $this->request->getGet('start') ?? date('Y-m-01'); // Default to 1st of month if not provided
        $this->data['enddate'] = $this->request->getGet('end') ?? date('Y-m-t'); // Default to end of current month if not provided
        $this->data['month'] = $this->request->getGet('month') ?? date('m');
        $this->data['year'] = $this->request->getGet('year') ?? date('Y');


        match ($pageName) {
            'packages-list'    => $this->loadPackagesList_Manager(),
            'booking-list'    => $this->loadBookingList_Manager(),
            'departures'    => $this->loadDepartures_Manager(),
            default           => $this->loadOverview_Manager()
        };

        return $this->Render_Page_dashboard('manager-dashboard', $this->data, 'manager');
    }

    private function loadPackagesList_Manager(): void
    {
        $hiddenPackages = $this->request->getGet('hidden');
        $this->data['Packages'] = ($hiddenPackages !== null) ?  $this->PackageModel->getAllHiddenPackagesForAdminDashboard() : $this->PackageModel->getAllPackagesForAdminDashboard();
        //$this->data['Packages'] = $this->PackageModel->getAllPackagesForAdminDashboard();
        $this->data['pager'] = $this->PackageModel->pager;
    }
    private function loadBookingList_Manager(): void
    {
        $customer_id = $this->request->getGet('customer_id');
        if ($customer_id !== null) {
            $this->data['Bookings'] = $this->BookingModel->getBookingsByCustomerID($customer_id, $this->data['startdate'], $this->data['enddate']);
        } else {
            $this->data['Bookings'] = $this->BookingModel->getAllBookingsForAdminDashboard($this->data['startdate'], $this->data['enddate']);
        }
        $this->data['pager'] = $this->BookingModel->pager;
    }
    private function loadDepartures_Manager(): void
    {
        $this->data['Departures'] = $this->BookingModel->getBookingsByDepartureDates($this->data['todaydate'], $this->activeStatuses());
    }
    private function loadOverview_Manager(): void
    {
        $statuses = $this->activeStatuses();
        // Booking Counts
        $this->data['BookingsCount_Month'] = $this->BookingModel->getAllBookingsCountAdmin($this->data['month'], $this->data['year'], $statuses);
        // Booking Collection with total person
        $this->data['TotalPersons_Month'] = $this->BookingModel->getSumofColumn($this->data['month'], $this->data['year'], $statuses, 'adults');
        $this->data['TotalRevenue_Month'] = $this->BookingModel->getSumofColumn($this->data['month'], $this->data['year'], $statuses, 'total_package_cost');
        // Charts Data 


        $this->data['EmployeeBooking_Month'] = $this->BookingModel->getEmployeesBookingsCountwithPaxMonthAdmin($this->data['month'], $this->data['year'], $statuses);
        $this->data['Annual_Revenue'] = $this->BookingModel->getAnnualSalesRevenueAdmin($this->data['year'], $statuses);
        $this->data['Annual_Pax'] = $this->BookingModel->getAnnualPaxAdmin($this->data['year'], $statuses);
        $this->data['Annual_Booking'] = $this->BookingModel->getAnnualBookingsAdmin($this->data['year'], $statuses);
        $this->data['BookingCountByStatus'] = $this->BookingModel->getBookingsStatusCountsAdmin($this->data['month'], $this->data['year']);
        $this->data['BookingCountByHeard'] = $this->BookingModel->getAnnualBookingsHeardCountsAdmin($this->data['year']);
    }
    /*-------------------------------------------------
    ----------      Manager Pages End -----------------
    --------------------------------------------------*/


    /*-------------------------------------------------
    ----------      User(Customer) Pages --------------
    --------------------------------------------------*/
    public function UserDashboard($pageName = null)
    {

        $this->data['User'] = $this->UserModel->getUserByID((int) $this->data['id']);

        $pages = $this->UserPages();
        $this->data['pagenames'] = $pages;
        $this->data['pagename'] = $pageName;

        // If a pageName is passed, validate that it exists inside the 'link' column
        if ($pageName !== null) {
            $validLinks = array_column($pages, 'link');
            if (!in_array($pageName, $validLinks, true)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
        }

        match ($pageName) {
            'bookings'          => $this->loadBooking_User(),
            'you-as-travelbuddy' => $this->loadTravelBuddy_User(),
            default             => $this->loadOverview_User()
        };

        return $this->Render_Page_dashboard('user-dashboard', $this->data, 'user');
    }
    private function loadBooking_User(): void
    {
        $this->data['Bookings'] = $this->BookingModel->getUserBookingsByContact($this->data['contact']);
    }
    private function loadTravelBuddy_User(): void
    {
        $this->data['CustomerAsTravelBuddy'] = $this->BookingModel->getBookingWherePaxContactExist($this->data['contact']);
    }
    private function loadOverview_User(): void
    {
        $this->data['CustomerBookingsCount'] = $this->BookingModel->getUserBookingsCountByContact($this->data['contact']);
        $this->data['CustomerAsTravelBuddyCount'] = $this->BookingModel->getBookingCountWherePaxContactExist($this->data['contact']);
        $this->data['Points'] = $this->PointModel->getUserPointsBalance((int) $this->data['id']);
        $this->data['PointsUsed'] = $this->PointModel->getUserPointsUsed((int) $this->data['id']);
    }
    /*-------------------------------------------------
    ----------   User(Customer) Pages End   -----------
    --------------------------------------------------*/
}
