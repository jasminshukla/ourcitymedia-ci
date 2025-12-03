<?php


class Notification_model extends CI_Model
{
	
	public function getVendorNotificationResultData()
	{
		$this->db
        ->select('t1.*')
        ->from('notifications t1')
        ->where('find_in_set("vendor", t1.to)')
		->order_by('t1.id','desc')
		->limit(3,0);
        $query = $this->db->get();
		return $query->result_array();
	}
	public function getStaffNotificationResultData()
	{
		$this->db
        ->select('t1.*')
        ->from('notifications t1')
        ->where('find_in_set("staff", t1.to)')
		->order_by('t1.id','desc')
		->limit(3,0);
        $query = $this->db->get();
		return $query->result_array();
	}
	public function getUserNotificationResultData()
	{
		$this->db
        ->select('t1.*')
        ->from('notifications t1')
        ->where('find_in_set("user", t1.to)')
		->order_by('t1.id','desc')
		->limit(3,0);
        $query = $this->db->get();
		return $query->result_array();
	}
	public function getNotificationResultData($usertype,$notification_cond=null)
	{
		$this->db
        ->select('t1.*')
        ->from('notifications t1');
		if($usertype == 'staff'){
			$this->db->where('find_in_set("staff", t1.to)');
		}else if($usertype == 'vendor'){
			$this->db->where('find_in_set("vendor", t1.to)');
		}
		else if($usertype == 'user'){
			$this->db->where(['find_in_set("user", t1.to)','user_id'=>NULL]);
		}
		if(isset($notification_cond) && $notification_cond!==null){
			$this->db->where($notification_cond);
		}
		$this->db->order_by('t1.id','DESC')
		->limit(3,0);
        $query = $this->db->get();
		return $query->result_array();
	}
	public function getSupportTicketNotificationResultData($notification_cond=null,$user_id=null)
	{
		$this->db
        ->select('t1.*')
        ->from('notifications t1');
	$this->db->where(['to'=>'user']);
	if(isset($notification_cond) && $notification_cond!==null){
			$this->db->where($notification_cond);
		}
		if(isset($user_id) && $user_id!==null){
			    $this->db->where(['user_id'=>$user_id]);
		    }
		$this->db->order_by('t1.id','DESC')
		->limit(3,0);
        $query = $this->db->get();
		return $query->result_array();
	}
	
}
?>