<?php
require "dbkoneksi.php";

function getDistanceBetweenPointsNew($latitude1, $longitude1, $latitude2, $longitude2, $unit = 'miles') {
  $theta = $longitude1 - $longitude2; 
  $distance = (sin(deg2rad($latitude1)) * sin(deg2rad($latitude2))) + (cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * cos(deg2rad($theta))); 
  $distance = acos($distance); 
  $distance = rad2deg($distance); 
  $distance = $distance * 60 * 1.1515; 
  switch($unit) { 
    case 'miles': 
      break; 
    case 'kilometers' : 
      $distance = $distance * 1.609344; 
  } 
  return (round($distance,2)); 
}

function cari_jarak($latitude_ati, $longitude_ati, $latitude_current, $longitude_current, $conn)
{
	$sql = "Declare
		@latitude_ati varchar(50),
		@longitude_ati varchar(50),
		@latitude_current varchar(50),
		@longitude_current varchar(50)

		SET @latitude_ati = '-6.365517541618979'
		SET @longitude_ati = '107.26991274206449'
		SET @latitude_current = '-6.366708642112716'
		SET @longitude_current = '107.26839591322889'

		SELECT (6371 * acos( 
						cos( radians(@latitude_ati)) /*latitude 1 */
					  * cos( radians(@latitude_current)) /*latitude 2 */
					  * cos( radians(@longitude_ati) - radians(@longitude_current)) /*longitude 1 - longitude 2 */ 
					  + sin( radians(@latitude_current))  /*latitude 2 */
					  * sin( radians(@latitude_ati)) /*latitude 1 */
						) ) as distance ";
	$stmt = sqlsrv_query($conn, $sql);
	while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
	{
		$result = $row['distance'];
		return $result;
	}
}

$latitude_ati = '-6.365517541618979';
$longitude_ati = '107.26991274206449';
$latitude_current = '-6.366708642112716';
$longitude_current = '107.26839591322889';

echo cari_jarak($latitude_ati, $longitude_ati, $latitude_current, $longitude_current, $conn);


?>

