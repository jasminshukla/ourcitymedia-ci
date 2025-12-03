<?php


class Inquiry_model extends CI_Model
{
	public function getInquiryRowData($id)
	{
		$query = $this->db
        ->select('t1.*,t2.name as project_name,t2.id as project_id')
        ->from('inquiry t1')
        ->join('projects t2', 't2.id = t1.project_id')        
        ->where(['t1.id' => $id])
        ->get();
		return $query->row_array();
	}
    public function getInquiryResultData($where)
	{
		$query = $this->db
        ->select('t1.*,t2.name as project_name,t2.id as project_id')
        ->from('inquiry t1')
        ->join('projects t2', 't2.id = t1.project_id')        
        ->where($where)
        ->get();
		return $query->result_array();
	}
}

?>