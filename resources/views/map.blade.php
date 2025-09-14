<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<HTML><HEAD><title>Online Playermap</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<style type="text/css">
<!--
body {
    margin-left: 0px;
    margin-top: 0px;
    margin-right: 0px;
    margin-bottom: 0px;
    color: #EABA28;
    background-color: #000000;
}
#world {
    position: absolute;
    height: 732px;
    width: 966px;
    left: 50%;
    margin-left: -483px;
    background-image: url({{ asset('img/map/azeroth.jpg') }});
    z-index: 10;
}
#outland {
    visibility: hidden;
    position: absolute;
    height: 732px;
    width: 966px;
    left: 50%;
    margin-left: -483px;
    background-image: url({{ asset('img/map/outland.jpg') }});
    z-index: 9;
}
#northrend {
    visibility: hidden;
    position: absolute;
    height: 732px;
    width: 966px;
    left: 50%;
    margin-left: -483px;
    background-image: url({{ asset('img/map/northrend.jpg') }});
    z-index: 8;
}
#pointsOldworld {
    position: absolute;
    height: 732px;
    width: 966px;
    left: 50%;
    margin-left: -483px;
    z-index: 100;
}
#pointsOutland {
    visibility: hidden;
    position: absolute;
    height: 732px;
    width: 966px;
    left: 50%;
    margin-left: -483px;
    z-index: 99;
}
#pointsNorthrend {
    visibility: hidden;
    position: absolute;
    height: 732px;
    width: 966px;
    left: 50%;
    margin-left: -483px;
    z-index: 98;
}
#serverstatus {
    position: absolute;
    top: 10px;
    left: 10px;
    z-index: 200;
}
#server_info {
    position: absolute;
    top: 40px;
    left: 10px;
    z-index: 200;
}
#tip {
    position: absolute;
    visibility: hidden;
    z-index: 300;
}
-->
</style>
</HEAD>
<body onload="start()">
<div id="serverstatus">
    <table align="center" border="0" cellspacing="0" cellpadding="0" width="156px" height="36px">
        <tr><td id="status" class="statustext"></td></tr>
    </table>
</div>
<div id="server_info"></div>
<div id="tip"></div>
<div ID="pointsOldworld"></div>
<div ID="pointsOutland"></div>
<div ID="pointsNorthrend"></div>
<div ID="world"></div>
<div ID="outland"></div>
<div ID="northrend"></div>

<script type="text/javascript">
var current_map = 0;
var time = 5;
var show_time = 1;
var show_status = 1;

var maps_count = 3;
var maps_array = [0,1,530,571,609];
var maps_name_array = ["Azeroth","Outland","Northrend"];

var race_name = {0:''};
var class_name = {0:''};

var instances_x = [];
var instances_y = [];

function start() {
    reset();
}

function reset() {
    load_data();
}

function load_data() {
    var req = new XMLHttpRequest();
    req.onreadystatechange = function() {
        if (req.readyState == 4) {
            if (req.status == 200) {
                show(JSON.parse(req.responseText).online);
            }
        }
    };
    req.open('GET', '/api/players', true);
    req.send();
}

function show(data) {
    // Simplified show function
    document.getElementById("server_info").innerHTML = 'Total: ' + (data[0][0] + data[0][1] + data[1][0] + data[1][1] + data[2][0] + data[2][1]);
}

</script>
</body>
</HTML>