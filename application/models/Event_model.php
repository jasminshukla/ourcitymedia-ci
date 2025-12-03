<?php


class Event_model extends CI_Model
{
	public function getEvent()
	{
		$query = $this->db
        ->select('t1.*,t3.name as language_name,t3.id as language_id,t4.name as city_name,t4.id as city_id')
        ->from('events t1') 
        ->join('news_language t3', 't3.id = t1.language_id')   
        ->join('news_city t4', 't4.id = t1.city_id')    
        ->get();
		return $query->result_array();
	}
    public function getEventRowData($id,$cond=false,$cat_id=false,$language_id=false)
	{
		$this->db
        ->select('t1.*,t1.category_id as cids,t2.name as category_name,t3.name as language_name,t4.name as city_name,t4.id as city_id')
        ->from('events t1')
        ->join('event_category t2', 't2.id = t1.category_id')    
        ->join('news_language t3', 't3.id = t1.language_id')   
        ->join('news_city t4', 't4.id = t1.city_id')   
        ->where('t1.id',$id);
        if($cat_id !== false && $cat_id !== '')
        {
            $this->db->where('find_in_set("'.$cat_id.'", t1.category_id)');
        }
        if($language_id !== false && $language_id !== '')
        {
            $this->db->where('t1.language_id',$language_id);
        }
        if($cond !== false)
        {
            $this->db->where($cond);
        }
        $query = $this->db->get();
		return $query->row_array();
	}
	public function getEventResultData($where)
	{
	    $query = $this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t3.id as language_id,t4.name as city_name,t4.id as city_id')
        ->from('events t1')
        ->join('event_category t2', 't2.id = t1.category_id')    
        ->join('news_language t3', 't3.id = t1.language_id')   
        ->join('news_city t4', 't4.id = t1.city_id')       
        ->where($where)
        ->get();
        return $query->result_array();
	}
	public function addEvent($data)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/events';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!empty($_FILES['media_url']['name'])) {
            //upload images
            $_FILES['media_urls']['name'] = $_FILES['media_url']['name'];
            $_FILES['media_urls']['type'] = $_FILES['media_url']['type'];
            $_FILES['media_urls']['tmp_name'] = $_FILES['media_url']['tmp_name'];
            $_FILES['media_urls']['size'] = $_FILES['media_url']['size'];
            $_FILES['media_urls']['error'] = $_FILES['media_url']['error'];

            if ($this->upload->do_upload('media_urls')) {
                $image_data = $this->upload->data();
                $config2 = array(
                    'image_library' => 'gd2', //get original image
                    'source_image' =>  './assets/uploads/events/'. $image_data['file_name'],
                    'width' => 350,
                    'height' => 250,
                    'maintain_ratio' => FALSE,
                    'new_image' =>  './assets/uploads/events/'. $image_data['file_name'],

                );
                $this->load->library('image_lib');
                $this->image_lib->initialize($config2);
                $this->image_lib->resize();
                $this->image_lib->clear();
                $fileName = "events/" . $image_data['file_name'];
            }
            $data['media_url'] = $fileName;
        } else {
            $data['media_url'] = "";
        }
        if (!empty($fileName))
        {  
            // return $this->db->insert('events', $data);
        }
         return $this->db->insert('events', $data);
	}
    public function updateEvent($data,$id)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/events';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!empty($_FILES['e_media_url']['name'])) {
            //upload images
            $_FILES['e_media_urls']['name'] = $_FILES['e_media_url']['name'];
            $_FILES['e_media_urls']['type'] = $_FILES['e_media_url']['type'];
            $_FILES['e_media_urls']['tmp_name'] = $_FILES['e_media_url']['tmp_name'];
            $_FILES['e_media_urls']['size'] = $_FILES['e_media_url']['size'];
            $_FILES['e_media_urls']['error'] = $_FILES['e_media_url']['error'];

            if ($this->upload->do_upload('e_media_urls')) {
                $image_data = $this->upload->data();
                $config2 = array(
                    'image_library' => 'gd2', //get original image
                    'source_image' =>  './assets/uploads/events/'. $image_data['file_name'],
                    'width' => 350,
                    'height' => 250,
                    'maintain_ratio' => FALSE,
                    'new_image' =>  './assets/uploads/events/'. $image_data['file_name'],

                );
                $this->load->library('image_lib');
                $this->image_lib->initialize($config2);
                $this->image_lib->resize();
                $this->image_lib->clear();
                $fileName = "events/" . $image_data['file_name'];
            }
            // print_r( $this->upload->display_errors());
            // die('A');
            $data['media_url'] = $fileName;
            if (!empty($fileName))    
            {
                $cat_images = $this->model->getRowData('events',['id'=>$id]);
                $cat_image = ltrim($cat_images['media_url'], '/');
                if(is_file('./assets/uploads/'.$cat_image))
                {
                    unlink('./assets/uploads/'.$cat_image);
                }
            }
        } 
        return $this->db->where('id', $id)->update('events', $data); 
	}
    public function deleteEvent($id)
    {
        $cat_images = $this->model->getRowData('events',['id'=>$id]);
        $cat_image = ltrim($cat_images['media'], '/');
        if(is_file('./assets/uploads/'.$cat_image))
        {
            unlink('./assets/uploads/'.$cat_image);
        }
		return $this->db->where('id', $id)->delete('events');
	}
    public function getEventAttendeeResultData($where=null)
	{
	    $this->db
        ->select('t1.*,t2.title as event_title,t2.id as event_id,t3.id as user_id,t3.fullname as user_name,t3.emailid as user_email,t3.mobile as user_mobile,t4.type as event_type')
        ->from('event_attendee t1')
        ->join('events t2', 't2.id = t1.event_id','left')    
        ->join('user t3', 't3.id = t1.user_id','left')
        ->join('event_type t4', 't4.id = t1.event_types','left'); 
        if(isset($where) && $where!==null){
            $this->db->where($where);
        } 
        $query = $this->db->get();
        return $query->result_array();
	}
    public function getEventPaymentResultData()
	{
	    $query = $this->db
        ->select('t1.*,t2.title as event_title,t2.id as event_id,t3.id as user_id,t3.fullname as user_name,t3.emailid as user_email,t3.mobile as user_mobile')
        ->from('event_payments t1')
        ->join('events t2', 't2.id = t1.event_id')    
        ->join('user t3', 't3.id = t1.user_id')  
        ->get();
        return $query->result_array();
	}
    public function getSavedEventResultData($user_id)
	{
		$query = $this->db
        ->select('t1.event_id,t1.created,t3.title as event_title,t3.description,t3.media_type,t3.media_url,t3.is_paid,t3.amount,t4.name as category_name,t4.id as category_id,t5.name as language_name,t5.id as language_id,t6.name as city_name,t6.id as city_id')
        ->from('saved_event t1')    
        ->join('events t3', 't3.id = t1.event_id')    
        ->join('event_category t4', 't4.id = t3.category_id')    
        ->join('news_language t5', 't5.id = t3.language_id')   
        ->join('news_city t6', 't6.id = t3.city_id')    
        ->where('t1.user_id',$user_id)
        ->get();
		return $query->result_array();
	}
  
}

?>