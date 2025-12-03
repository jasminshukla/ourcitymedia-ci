<?php 
class Payment_model extends CI_Model
{

    public function getPaymentResultData($where =null)
	{
        $this->db
        ->select('t1.*,t2.order_id,t2.id as order_primary_id,t3.fullname as staff_name')
        ->from('payment t1')
        ->join('subscription t2', 't2.id = t1.order_id','left') 
        ->join('staff t3', 't3.id = t1.staff_id','left');
        if($where!==null)
        {
            $this->db->where($where);
        }
        $query = $this->db->get();
		return $query->result_array();
	}
	public function getPaymentRowData($id)
	{
		$query = $this->db
        ->select('t1.*,t2.order_id,t2.id as order_primary_id,t3.fullname as staff_name')
        ->from('payment t1')
        ->join('subscription t2', 't2.id = t1.order_id','left') 
        ->join('staff t3', 't3.id = t1.staff_id','left')
        ->where('t1.id',$id) 
        ->get();
		return $query->row_array();
	}

}

?>