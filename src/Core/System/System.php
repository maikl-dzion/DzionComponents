<?php

namespace Dzion\Core\System;

class System
{

    public function getInfo()
    {
        return php_uname();
    }

    public function getHostname()
    {
        return php_uname('n');
    }

    public function getName()
    {
        return php_uname('s');
    }

    public function getVersion()
    {
        return php_uname('v');
    }

    public function getRelease()
    {
        return php_uname('r');
    }

    public function getMachine()
    {
        return php_uname('m');
    }

    public function getPhpSapi()
    {
        return php_sapi_name();
    }

    public function getPhpVersion()
    {
        return phpversion();
    }

    public function getPhpExtensionVersion($extension)
    {
        return phpversion($extension);
    }

    public function getPhpExtensions($zendExtensions = false)
    {
        return get_loaded_extensions($zendExtensions);
    }

    public function isPhpExtensionLoaded($extension)
    {
        return (bool)extension_loaded($extension);
    }

    public function getZendVersion()
    {
        return zend_version();
    }

    public function getZendOptimizerVersion()
    {
        return function_exists('zend_optimizer_version') ? zend_optimizer_version() : false;
    }

    public function getConfigurations($extension = null, $details = true)
    {
        return call_user_func_array('ini_get_all', func_get_args());
    }

    public function getMacAddress()
    {
        switch (PHP_OS) {
            default:
            case 'Darwin':
            case 'FreeBSD':
                $cmd = '/sbin/ifconfig';
                break;
            case 'Windows':
                $cmd = "ipconfig /all ";
                break;
        }

        $string = trim(shell_exec($cmd));

        if (preg_match_all('/([0-9a-f]{2}:){5}\w\w/i', $string, $matches)) {
            if (isset($matches[ 0 ])) {
                return reset($matches[ 0 ]); // get first mac address
            }
        } else {
            return implode(':', str_split(substr(md5('none'), 0, 12), 2));
        }
    }

    public function getLoadAvg($interval = 1)
    {
        $rs = sys_getloadavg();
        $interval = $interval >= 1 && 3 <= $interval ? $interval : 1;
        $load = $rs[ $interval ];

        return round(($load * 100) / $this->getCpuCores(), 2);
    }

    public function getCpuCores()
    {
        $numCpus = 1;
        if (is_file('/proc/cpuinfo')) {
            $cpuinfo = file_get_contents('/proc/cpuinfo');
            preg_match_all('/^processor/m', $cpuinfo, $matches);
            $numCpus = count($matches[ 0 ]);
        } else {
            if ('WIN' == strtoupper(substr(PHP_OS, 0, 3))) {
                $process = @popen('wmic cpu get NumberOfCores', 'rb');
                if (false !== $process) {
                    fgets($process);
                    $numCpus = intval(fgets($process));
                    pclose($process);
                }
            } else {
                $process = @popen('sysctl -a', 'rb');
                if (false !== $process) {
                    $output = stream_get_contents($process);
                    preg_match('/hw.ncpu: (\d+)/', $output, $matches);
                    if ($matches) {
                        $numCpus = intval($matches[ 1 ][ 0 ]);
                    }
                    pclose($process);
                }
            }
        }

        return $numCpus;
    }
}
