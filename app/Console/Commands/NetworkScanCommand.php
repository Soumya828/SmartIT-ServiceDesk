<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\NetworkScan;
use App\Models\DiscoveredDevice;
use Illuminate\Support\Str;

class NetworkScanCommand extends Command
{
    protected $signature = 'network:scan {range} {--name=}';
    protected $description = 'Perform a basic network discovery over an IP range (best-effort)';

    public function handle()
    {
        $range = $this->argument('range');
        $name = $this->option('name') ?? 'Scan '.$range;

        $scan = NetworkScan::create(['name' => $name, 'range' => $range, 'started_at' => now(), 'performed_by' => auth()->id() ?? null]);

        $ips = $this->expandRange($range);
        $count = 0;
        foreach ($ips as $ip) {
            $this->info("Scanning $ip...");
            // simple alive check
            $alive = $this->ping($ip);
            if (!$alive) continue;

            $hostname = gethostbyaddr($ip);
            if ($hostname === $ip) $hostname = null;

            $mac = $this->lookupMac($ip);

            $device = DiscoveredDevice::updateOrCreate(
                ['ip' => $ip],
                ['hostname' => $hostname, 'mac' => $mac, 'os' => null, 'network_scan_id' => $scan->id, 'discovered_at' => now(), 'last_seen_at' => now(), 'meta' => ['scanned_via' => php_uname()]]
            );
            $count++;
        }

        $scan->update(['finished_at' => now(), 'results_count' => $count]);
        $this->info("Scan complete. $count devices discovered.");
        return 0;
    }

    protected function ping(string $ip): bool
    {
        $os = PHP_OS_FAMILY;
        if ($os === 'Windows') {
            $cmd = sprintf('ping -n 1 -w 1000 %s', escapeshellarg($ip));
        } else {
            $cmd = sprintf('ping -c 1 -W 1 %s', escapeshellarg($ip));
        }
        exec($cmd, $output, $rc);
        return $rc === 0;
    }

    protected function lookupMac(string $ip): ?string
    {
        // best-effort: parse `arp -a` output after ping
        exec('arp -a', $out);
        foreach ($out as $line) {
            if (str_contains($line, $ip)) {
                // parse mac like 00-11-22-33-44-55 or 00:11:22:33:44:55
                if (preg_match('/([0-9a-fA-F]{2}([-:])){5}[0-9a-fA-F]{2}/', $line, $m)) {
                    return strtolower(str_replace('-', ':', $m[0]));
                }
            }
        }
        return null;
    }

    protected function expandRange(string $range): array
    {
        // Accept CIDR or single IP
        if (str_contains($range, '/')) {
            [$subnet, $mask] = explode('/', $range);
            $mask = (int)$mask;
            $ip = ip2long($subnet);
            $hosts = pow(2, 32 - $mask) - 2;
            $start = $ip + 1;
            $end = $ip + $hosts;
            $ips = [];
            for ($i = $start; $i <= $end; $i++) {
                $ips[] = long2ip($i);
            }
            return $ips;
        }
        if (str_contains($range, '-')) {
            [$start, $end] = explode('-', $range);
            $startIp = ip2long(trim($start));
            $endIp = ip2long(trim($end));
            $ips = [];
            for ($i = $startIp; $i <= $endIp; $i++) $ips[] = long2ip($i);
            return $ips;
        }
        return [$range];
    }
}
