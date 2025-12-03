<?php


class Advertiser_model extends CI_Model
{
	public function getAdvertiserRowData($id)
	{
        $query = $this->db
        ->select('t1.*,t2.name as country_name,t3.name as state_name,t4.name as city_name')
        ->from('advertiser t1')
        ->join('countries t2', 't2.id = t1.country') 
        ->join('states t3', 't3.id = t1.state') 
        ->join('cities t4', 't4.id = t1.city') 
        ->where(['t1.id'=>$id])
        ->get();
		return $query->row_array();
	}
}

?>