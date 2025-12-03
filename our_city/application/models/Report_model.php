<?php


class Report_model extends CI_Model
{
	public function getReporting($from_date,$to_date,$type)
	{
        if($type !== '')
        {
            return $this->db->get_where($type, ['DATE(created) >='=>$from_date , 'DATE(created) <='=>$to_date])->result_array();
        }
	}
}

?>