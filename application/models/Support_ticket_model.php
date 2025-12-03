<?php


class Support_ticket_model extends CI_Model
{
    public function getSupportTicketResultData($where=null,$status=null)
	{
        $this->db
        ->select('t1.*,t2.fullname,t2.emailid')
        ->from('support_ticket t1')
        ->join('user t2', 't2.id = t1.user_id') 
        ->order_by('t1.id','DESC');
        if($where !== null)
        {
            $this->db->where($where);
        }
        if($status !== null){
            $this->db->where('t1.status',$status);
        }
        $query = $this->db->get();
		return $query->result_array();
	}
    public function getSupportTicketChatResultData($ticket_id,$user_id=null)
	{
        $query = $this->db
        ->select('t1.*,t2.fullname,t2.emailid,t3.subject,t3.problem,t3.category,t3.status,t3.ticket_id,t3.id as tid')
        ->from('support_ticket_chat t1')
        ->join('user t2', 't2.id = t1.user_id') 
        ->join('support_ticket t3', 't3.id = t1.ticket_id') 
        ->where(['t1.ticket_id'=>$ticket_id,'t1.user_id'=>$user_id])
        ->get();
		return $query->result_array();
	}
}

?>