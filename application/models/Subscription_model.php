<?php


class Subscription_model extends CI_Model
{
    
    public function getSubscriptionResultData($where = null,$vendor = null,$staff = null,$user = null)
	{
        $this->db
        ->select('t1.*,t2.fullname as user_name,t3.name as plan_name,t4.fullname as staff_name,t5.name as vendor_name,t6.created as payment_date,t6.id as payment_id')
        ->from('subscription t1')
        ->join('user t2', 't2.id = t1.user_id','left') 
        ->join('subscription_plans t3', 't3.id = t1.plan_id','left') 
        ->join('staff t4', 't4.id = t1.staff_id','left')
        ->join('vendor t5', 't5.id = t1.vendor_id','left')
        ->join('payment t6', 't6.order_id = t1.id','left')
        ->order_by('t6.created','DESC');
        if($where !== null)
        {
            $this->db->where($where);
        }
        if($vendor !== null){
            $this->db->where('t1.vendor_id',$vendor);
        }
        if($staff !== null){
            $this->db->where('t1.staff_id',$staff);
        }
        if($user !== null){
            $this->db->where('t1.user_id',$user);
        }
        $query = $this->db->get();
		return $query->result_array();
	}
    public function getSubscriptionPlanResultData($where = null)
	{
        $this->db
        ->select('t1.*,t2.name as vendor_name')
        ->from('subscription_plans t1')
        ->join('vendor t2', 't2.id = t1.vendor_id','left');
        if($where !== null)
        {
            $this->db->where($where);
        }
        $query = $this->db->get();
		return $query->result_array();
	}
	public function getSubscriptionRowData($id)
	{
		$query = $this->db
        ->select('t1.*,t2.fullname as user_name,t3.name as plan_name,t4.fullname as staff_name,t5.name as vendor_name')
        ->from('subscription t1')
        ->join('user t2', 't2.id = t1.user_id','left') 
        ->join('subscription_plans t3', 't3.id = t1.plan_id','left') 
        ->join('staff t4', 't4.id = t1.staff_id','left') 
        ->join('vendor t5', 't5.id = t1.vendor_id','left')
        ->where('t1.id',$id) 
        ->get();
		return $query->row_array();
	}
    public function getSubscriptionExpiryTobeResultData($where = null)
	{
        $this->db
        ->select('t1.*,t2.fullname as user_name,t3.name as plan_name,t4.fullname as staff_name,t5.name as vendor_name,t6.created as payment_date,t6.id as payment_id')
        ->from('subscription t1')
        ->join('user t2', 't2.id = t1.user_id','left') 
        ->join('subscription_plans t3', 't3.id = t1.plan_id','left') 
        ->join('staff t4', 't4.id = t1.staff_id','left')
        ->join('vendor t5', 't5.id = t1.vendor_id','left')
        ->join('payment t6', 't6.order_id = t1.id','left')
        ->order_by('DATE(t1.expiry_date)','ASC')
        ->where('DATE(t1.expiry_date)  > ',  date('Y-m-d'));
        if($where !== null)
        {
            $this->db->where($where);
        }
        $query = $this->db->get();
		return $query->result_array();
	}
}

?>