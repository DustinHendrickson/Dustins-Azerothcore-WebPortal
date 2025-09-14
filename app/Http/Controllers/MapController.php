<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Character;
use App\Models\GroupMember;
use App\Models\Realmlist;
use App\Models\Uptime;
use Illuminate\Support\Facades\DB;

class MapController extends Controller
{
    public function index()
    {
        return view('map');
    }

    public function players()
    {
        // Logic from pomm_play.php
        $realm_id = 1; // Hardcoded for now

        // Get GM accounts
        $gm_accounts = [];
        $query = DB::connection('auth')->table('account_access')->where('gmlevel', '>', 0)->pluck('id');
        $gm_accounts = $query->toArray();

        // Get groups
        $groups = [];
        $groupMembers = GroupMember::whereIn('memberGuid', Character::where('online', 1)->pluck('guid'))->get();
        foreach ($groupMembers as $member) {
            $groups[$member->memberGuid] = $member->memberGuid;
        }

        $Count = array_fill(0, 3, [0, 0]); // For Azeroth, Outland, Northrend

        $Horde_races = 0x2B2;
        $Alliance_races = 0x44D;
        $outland_inst = [540, 542, 543, 544, 545, 546, 547, 548, 550, 552, 553, 554, 555, 556, 557, 558, 559, 562, 564, 565];
        $northrend_inst = [533, 574, 575, 576, 578, 599, 600, 601, 602, 603, 604, 608, 615, 616, 617, 619, 624, 631, 632, 649, 650, 658, 668, 724];

        $characters = Character::where('online', 1)
            ->select('account', 'name', 'class', 'race', 'level', 'gender', 'position_x', 'position_y', 'map', 'zone', 'extra_flags')
            ->orderBy('name')
            ->get();

        $arr = [];
        $i = 3; // After counts

        foreach ($characters as $result) {
            $Extention = 0;
            if ($result->map == 530 && $result->position_y > -1000 || in_array($result->map, $outland_inst)) {
                $Extention = 1;
            } elseif ($result->map == 571 || in_array($result->map, $northrend_inst)) {
                $Extention = 2;
            }

            $gm_player = false;
            $show_player = true;
            if (in_array($result->account, $gm_accounts)) {
                $gm_player = true;
                $show_player = false;
                if (true) { // gm_show_online
                    $show_player = true;
                }
                if (($result->extra_flags & 0x1) != 0) {
                    $show_player = false;
                }
                if (($result->extra_flags & 0x10) != 0) {
                    $show_player = false;
                }
                if (true) { // gm_add_suffix
                    $result->name = $result->name . ' <small style="color: #EABA28;">{GM}</small>';
                }
            }

            if ($gm_player == false || true) { // gm_include_online
                if ($Horde_races & (0x1 << ($result->race - 1))) {
                    $Count[$Extention][1]++;
                } elseif ($Alliance_races & (0x1 << ($result->race - 1))) {
                    $Count[$Extention][0]++;
                }
            }

            if ($gm_player && !$show_player) {
                continue;
            }

            $char_data = 0;
            $char_flags = $char_data;
            $char_dead = ($char_flags & 0x11) ? 1 : 0;

            $arr[$i]['x'] = $result->position_x;
            $arr[$i]['y'] = $result->position_y;
            $arr[$i]['dead'] = $char_dead;
            $arr[$i]['name'] = $result->name;
            $arr[$i]['map'] = $result->map;
            $arr[$i]['zone'] = $this->get_zone_name($result->zone);
            $arr[$i]['cl'] = $result->class;
            $arr[$i]['race'] = $result->race;
            $arr[$i]['level'] = $result->level;
            $arr[$i]['gender'] = $result->gender;
            $arr[$i]['Extention'] = $Extention;
            $arr[$i]['memberGuid'] = isset($groups[$result->guid]) ? $groups[$result->guid] : 0;
            $i++;
        }

        usort($arr, function($a, $b) {
            if ($a['memberGuid'] == $b['memberGuid']) {
                return strcmp($a['name'], $b['name']);
            }
            return ($a['memberGuid'] < $b['memberGuid']) ? -1 : 1;
        });

        $arr = array_merge($Count, $arr);

        // Status
        $status = null;
        $uptime = Uptime::orderBy('starttime', 'desc')->first();
        if ($uptime) {
            $status['online'] = true; // Assume online
            $status['uptime'] = time() - $uptime->starttime;
            $status['maxplayers'] = $uptime->maxplayers;
            $status['gmonline'] = 0; // TODO
        }

        return response()->json([
            'online' => $arr,
            'status' => $status
        ]);
    }

    private function get_zone_name($zone_id)
    {
        // TODO: Implement zone names
        return 'Unknown zone ' . $zone_id;
    }
}
