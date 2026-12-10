<?php

/**
 * managedinstalls class
 *
 * @package munkireport
 * @author
 **/
class managedinstalls_controller extends Module_controller
{

    protected $module_path;
    protected $view_path;

    /*** Protect methods with auth! ****/
    public function __construct()
    {
        // Store module path
        $this->module_path = dirname(__FILE__);
        $this->view_path = dirname(__FILE__) . '/views/';
    }

      /**
     * Get managedinstalls information for serial_number
     *
     * @param string $serial serial number
     **/
    public function get_data($serial_number = '')
    {
        $out = array();
        if (! $this->authorized()) {
            $out['error'] = 'Not authorized';
        } else {
            $out = Managedinstalls_model::where('managedinstalls.serial_number', $serial_number)
                ->filter()
                ->get();
        }

        $obj = new View();
        $obj->view('json', array('msg' => $out));
    }

    // ------------------------------------------------------------------------

    /**
     * Get pending installs
     *
     *
     * @param string $type Type, munki or apple
     **/
    public function get_pending_installs($type = "munki")
    {
        jsonView($this->get_pending_items('pending_install', $type));
    }

    // ------------------------------------------------------------------------

    /**
     * Get pending removals
     *
     *
     * @param string $type Type, munki or apple
     **/
    public function get_pending_removals($type = "munki")
    {
        jsonView($this->get_pending_items('pending_removal', $type));
    }

    // ------------------------------------------------------------------------

        /**
     * Get pending items
     *
     *
     * @param string $status Type, pending_removal or pending_install
     * @param string $type Type, munki or apple
     **/
    private function get_pending_items($status, $type)
    {     
        $hoursBack = 24 * 7; // Hours back
        $fromdate = time() - 3600 * $hoursBack;

        $query = Managedinstalls_model::selectRaw('name, version, display_name, COUNT(*) as count')
            ->where('managedinstalls.status', $status)
            ->where('reportdata.timestamp', '>', $fromdate)
            ->where('type', $type)
            ->filter()
            ->groupBy('name', 'display_name', 'version')
            ->orderBy('count', 'desc');

        return $query->get()->toArray();        
    }

    // ------------------------------------------------------------------------

    /**
     * Get package statistics
     *
     * Get statistics about a package
     *
     * @param string name Package name
     * @return {11:return type}
     */
    public function get_pkg_stats($pkg = '')
    {
        $out = array();
        if (! $this->authorized()) {
            $out['error'] = 'Not authorized';
        } else {
            $query = Managedinstalls_model::selectRaw('name, version, display_name')
                ->selectRaw("SUM(CASE WHEN managedinstalls.status IN ('installed', 'install_succeeded') THEN 1 ELSE 0 END) AS installed")
                ->selectRaw("SUM(CASE WHEN managedinstalls.status = 'install_failed' THEN 1 ELSE 0 END) AS install_failed")
                ->selectRaw("SUM(CASE WHEN managedinstalls.status = 'pending_install' THEN 1 ELSE 0 END) AS pending_install")
                ->selectRaw("SUM(CASE WHEN managedinstalls.status = 'removed' THEN 1 ELSE 0 END) AS removed")
                ->selectRaw("SUM(CASE WHEN managedinstalls.status = 'pending_removal' THEN 1 ELSE 0 END) AS pending_removal")
                ->selectRaw("SUM(CASE WHEN managedinstalls.status = 'uninstalled' THEN 1 ELSE 0 END) AS uninstalled")
                ->selectRaw("SUM(CASE WHEN managedinstalls.status = 'uninstall_failed' THEN 1 ELSE 0 END) AS uninstall_failed")
                ->filter()
                ->groupBy('name', 'display_name', 'version')
                ->orderBy('version', 'desc');

            if ($pkg) {
                $query = $query->where('name', '=', $pkg);
            }

            $statusKeys = [
                'installed',
                'install_failed',
                'pending_install',
                'removed',
                'pending_removal',
                'uninstalled',
                'uninstall_failed',
            ];

            foreach ($query->get()->toArray() as $rs) {
                $row = [
                    'name' => $rs['name'],
                    'version' => $rs['version'],
                    'display_name' => $rs['display_name'],
                ];

                foreach ($statusKeys as $statusKey) {
                    $count = isset($rs[$statusKey]) ? (int) $rs[$statusKey] : 0;
                    if ($count > 0) {
                        $row[$statusKey] = $count;
                    }
                }

                $out[] = $row;
            }
        }

        $obj = new View();
        $obj->view('json', array('msg' => $out));
    }


    /**
     * Get installs statistics
     *
     * Undocumented function long description
     *
     * @param int $hours number of hours back or 0 for all
     * @return {11:return type}
     */
    public function get_stats($hours = 0)
    {
        $out = array();
        if (! $this->authorized()) {
            $out['error'] = 'Not authorized';
        } else {

            if ($hours > 0) {
                $timestamp = time() - 60 * 60 * $hours;
            } else {
                $timestamp = 0;
            }

            $query = Managedinstalls_model::selectRaw('managedinstalls.status, type, count(distinct reportdata.serial_number) as clients, count(managedinstalls.status) as total_items')
                ->join('machine', 'machine.serial_number', '=', 'managedinstalls.serial_number')    
                ->where('reportdata.timestamp', '>', $timestamp)
                ->whereNotNull('managedinstalls.type')
                ->filter()
                ->groupBy('managedinstalls.status', 'type');
            $out = $query->get()->toArray();     

        }

        $obj = new View();
        $obj->view('json', array('msg' => $out));
    }

    /**
     * undocumented function summary
     *
     * Undocumented function long description
     *
     * @param type var Description
     * @return {11:return type}
     */
    public function listing($name = '', $version = '')
    {
        if (! $this->authorized()) {
            redirect('auth/login');
        }
        $data['name'] = addslashes($name);
        $data['version'] = addslashes($version);
        $data['page'] = 'clients';
        $data['scripts'] = array("clients/client_list.js");
        $obj = new View();
        $obj->view('managed_installs_listing', $data, $this->view_path);
    }

    /**
     * View a file
     * TODO: move to parent?
     * @param string $page filename
     */
    public function view($page)
    {
        if (! $this->authorized()) {
            redirect('auth/login');
        }

        $obj = new View();
        $obj->view($page, '', $this->view_path);
    }

    /**
     * Get machines with $status installs
     *   *
     * @param integer $hours Number of hours to get stats from
     **/
    public function get_clients($status = 'pending_install', $hours = 24)
    {
        $out = [];
        if (! $this->authorized()) {
            $out['error'] = 'Not authorized';
        } else {
            $timestamp = time() - 60 * 60 * $hours;
            $query = Managedinstalls_model::selectRaw('computer_name, machine.serial_number, COUNT(*) as count')
                ->join('machine', 'machine.serial_number', '=', 'managedinstalls.serial_number')    
                -> where('managedinstalls.status', $status)
                ->filter()
                ->groupBy('machine.serial_number', 'computer_name')
                ->orderBy('count', 'desc');
            $out = $query->get()->toArray();        
        }

        $obj = new View();
        $obj->view('json', array('msg' => $out));
    }
} // END class managedinstalls_module
