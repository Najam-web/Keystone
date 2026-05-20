<table style="font-family:Arial; width:100%; padding: 20px;">
<tr>
    <td><b>Date</b></td>
    <td><b>Age</b></td>
    <td><b>Vaccine</b></td>
    <td><b>Avai</b></td>
    <td><b>State</b></td>
    <td><b>District</b></td>
    <td><b>PIN</b></td>
    <td><b>Hospital</b></td>
</tr>

<?php

if(isset($_GET['age'])) { 
    if(($_GET['age']!="18") && ($_GET['age']!="45") && ($_GET['age']!="")) {
        echo "Please select the correct Age"; die();  
    } elseif ($_GET['age']=="18") {
        $age = "18"; $noage = "45";
    } elseif ($_GET['age']=="45") {
        $age = "45"; $noage = "18";
    } elseif ($_GET['age']=="") {
        $age = ""; $noage = "X";
    }
} else { 
    $noage = "X";
};

if(isset($_GET['vaccine'])) { 
    if(($_GET['vaccine']!="COVISHIELD") && ($_GET['vaccine']!="COVAXIN") && ($_GET['vaccine']!="")) {
        echo "Please select the correct vaccine"; die();  
    } elseif ($_GET['vaccine']=="COVISHIELD") {
        $vaccine = "COVISHIELD"; $novaccine = "COVAXIN";
    } elseif ($_GET['vaccine']=="COVAXIN") {
        $vaccine = "COVAXIN"; $novaccine = "COVISHIELD";
    } elseif ($_GET['vaccine']=="") {
        $vaccine = ""; $novaccine = "X";
    }
} else { 
    $novaccine = "X";
};

if(isset($_GET['days'])) { 
    if(is_numeric($_GET['days'])) {
        $days = (int)($_GET['days']);
    } else {
        $days = "3";        
    }
} else { 
    $days = "3";
};

if(isset($_GET['pincode'])) { 
    if(is_numeric($_GET['pincode'])) {
        $pincode = (int)($_GET['pincode']);
    } else {
        $pincode = "";        
    }
} else { 
    $pincode = "";
};

$district_id[1] = 141;
$district_id[2] = 142;
$district_id[3] = 143;
$district_id[4] = 144;
$district_id[5] = 145;
$district_id[6] = 146;
$district_id[7] = 147;
$district_id[8] = 148;
$district_id[9] = 149;
$district_id[10] = 150;
$district_id[11] = 188;


$date = date("d-m-Y");
echo "<h1>Searching for "; 
if($vaccine=="") {echo "All Vaccines";} else { echo $vaccine; }
echo " for ";
if($age=="") { echo "All age"; } else { echo $age." years"; }
echo " on ". $date;
if ($pincode=="") {
    echo " in All districts ";
} else {
    echo " in pincode " . $pincode;
}
echo "</h1><br>";

$countdate = 1;
do {
    $dd = date("d");
    $mm = date("m");
    $yy = date("Y");
    $date = date('d-m-y',mktime(0,0,0,$mm,($dd+$countdate-1),$yy));
//    echo "<tr><td>".$date."</td><td>";

    $countdistrict = 1;
    do {
//        echo "<tr><td>".$countdistrict."-".$district_id[$countdistrict]."</td><td>";

        $random = rand(1,10000);
        if ($pincode == "") {
            $api_url = 'https://cdn-api.co-vin.in/api/v2/appointment/sessions/public/findByDistrict/?district_id='.$district_id[$countdistrict].'&date='.$date.'&random='.$random;
        } else {
            $api_url = 'https://cdn-api.co-vin.in/api/v2/appointment/sessions/public/findByPin/?pincode='.$pincode.'&date='.$date.'&random='.$random;
            $countdistrict = 100;
        };

        $json_data = file_get_contents($api_url);
        $response_data = json_decode($json_data);
        $center_data = $response_data->sessions;
        $center_data = array_slice($center_data, 0, 9);

        foreach ($center_data as $center) {
            if ((int)$center->available_capacity_dose2>0 && $center->min_age_limit!=$noage && $center->vaccine!=$novaccine) {
//            if ((int)$center->available_capacity_dose2>=0 && $center->min_age_limit=="18" && $center->vaccine=="COVAXIN") {

                echo "<tr><td>";
                echo $date;
                echo "</td><td>";
                echo $center->min_age_limit;
                echo "</td><td>";
                echo $center->vaccine;
                echo "</td><td>";
                echo $center->available_capacity_dose2;
                echo "</td><td>";
                echo $center->state_name;
                echo "</td><td>";
                echo $center->district_name;
                echo "</td><td>";
                echo $center->pincode;
                echo "</td><td>";
                echo $center->name;
                echo "</td><td>";
            }
        }

        $countdistrict++;
    } while ($countdistrict <= 11);

    $countdate++;
} while ($countdate <= $days);

?>
</table>

