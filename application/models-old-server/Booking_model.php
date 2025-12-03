<?php


class Booking_model extends CI_Model
{
	public function getBookingsData($cond)
	{
		$query = $this->db
        ->select('t1.*,t2.firstname,t2.lastname,t3.name as project_name,t4.name as property_name,t5.name as unit_name')
        ->from('bookings t1')
        ->join('users t2', 't2.id = t1.user_id')   
        ->join('projects t3', 't3.id = t1.project_id')  
        ->join('property_type t4', 't4.id = t1.property_type_id')  
        ->join('unit_type t5', 't5.id = t1.unit_type_id')
        ->where($cond)  
        ->get();
		return $query->result_array();
	}
    public function getBookingsRowData($id)
	{
		$query = $this->db
        ->select('t1.*,t2.firstname,t2.lastname,t3.name as project_name,t4.name as property_name,t5.name as unit_name')
        ->from('bookings t1')
        ->join('users t2', 't2.id = t1.user_id')   
        ->join('projects t3', 't3.id = t1.project_id')  
        ->join('property_type t4', 't4.id = t1.property_type_id')  
        ->join('unit_type t5', 't5.id = t1.unit_type_id')  
        ->where(['t1.id'=>$id])
        ->get();
		return $query->row_array();
	}
}

?>