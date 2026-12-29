<?php

use CFPropertyList\CFPropertyList;
use munkireport\processors\Processor;

class Managedinstalls_processor extends Processor
{
    private $timestamp;

    public function run($data)
    {
        $this->timestamp = date('Y-m-d H:i:s');

        if (! $data) {
            throw new Exception(
                "Error Processing Request: No data found", 1
            );
        }

        // Parse plist or YAML data
        $trimmedData = ltrim($data);
        if (strpos($trimmedData, '<?xml') === 0 || strpos($trimmedData, '<!DOCTYPE plist') !== false || strpos($trimmedData, '<plist') !== false) {
            $parser = new CFPropertyList();
            $parser->parse($data, CFPropertyList::FORMAT_XML);
            $mylist = $parser->toArray();
        } else {
            $mylist = \Symfony\Component\Yaml\Yaml::parse($data);
        }

        if (! $mylist) {
            return;
        }

        // Delete old entries
        Managedinstalls_model::where('serial_number', $this->serial_number)->delete();

        // List with fillable entries
        $fillable = [
            'serial_number' => $this->serial_number, 
            'name' => '',
            'display_name' => '',
            'version' => '',
            'size' => 0,
            'installed' => 0,
            'status' => '',
            'type' => '',
            'munki_timestamp' => null,
            'developer' => null,
            'optional_install' => null,
        ];

        $new_installs = [];
        $uninstalls = [];
        $save_array = [];

        # Loop through list
        foreach ($mylist as $name => $props) {
            // Get an instance of the fillable array
            $temp = $fillable;

            // Add name to temp
            $temp['name'] = $name;

            // Copy values and correct type
            foreach ($temp as $key => $value) {
                if (array_key_exists($key, $props)) {
                    $temp[$key] = $props[$key];
                    settype($temp[$key], gettype($value));
                }
            }

            // Set version
            if (isset($props['installed_version'])) {
                $temp['version'] = $props['installed_version'];
            } elseif (isset($props['version_to_install'])) {
                $temp['version'] = $props['version_to_install'];
            }

            // Set installed size
            if (isset($props['installed_size'])) {
                $temp['size'] = $props['installed_size'];
            }
            
            // Set timestamp (column is bigInteger: expect Unix timestamp; normalize if client sent date string)
            if (isset($props['timestamp'])) {
                $temp['munki_timestamp'] = $this->_normalizeMunkiTimestamp($props['timestamp']);
            }

            // Set developer
            if (isset($props['developer'])) {
                $temp['developer'] = $props['developer'];
            }

            // Set optional install flag
            if (isset($props['optional_install'])) {
                $temp['optional_install'] = $props['optional_install'];
            }

            $save_array[] = $temp;

            // Store new installs
            if ($temp['status'] == 'install_succeeded') {
                $new_installs[] = $temp;
            }

            // Store uninstalls
            if ($temp['status'] == 'uninstalled') {
                $uninstalls[] = $temp;
            }
        }

        $model = Managedinstalls_model::insertChunked(
            $save_array
        );

        $this->_storeEvents($new_installs, $uninstalls);

        return $this;
    }

    /**
     * Normalize munki_timestamp to integer (Unix timestamp) for bigInteger column.
     * Accepts numeric string/int from client; converts date strings to avoid SQL error.
     *
     * @param mixed $value
     * @return int|null
     */
    private function _normalizeMunkiTimestamp($value)
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_numeric($value)) {
            return (int) $value;
        }
        $ts = @strtotime((string) $value);
        return ($ts !== false) ? $ts : null;
    }

    private function _storeEvents($new_installs, $uninstalls)
    {
        if ($new_installs) {
            $count = count($new_installs);
            $msg = array('count' => $count);
            if ($count == 1) {
                $pkg = array_pop($new_installs);
                $msg['pkg'] = $pkg['display_name'] . ' ' . $pkg['version'];
            }
            $this->store_event(
                'success',
                'munki.package_installed',
                json_encode($msg)
            );
        }
        elseif ($uninstalls) {
            $count = count($uninstalls);
            $msg = array('count' => $count);
            if ($count == 1) {
                $pkg = array_pop($uninstalls);
                $msg['pkg'] = $pkg['display_name'] . ' ' . $pkg['version'];
            }
            $this->store_event(
                'success',
                'munki.package_uninstalled',
                json_encode($msg)
            );
        }
    }
}
