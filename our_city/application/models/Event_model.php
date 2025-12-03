<?php


class Event_model extends CI_Model
{
	public function getEvent()
	{
		$query = $this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t2.id as language_id,t4.name as city_name,t2.id as city_id')
        ->from('events t1')
        ->join('event_category t2', 't2.id = t1.category_id')    
        ->join('news_language t3', 't3.id = t1.language_id')   
        ->join('news_city t4', 't4.id = t1.city_id')    
        ->get();
		return $query->result_array();
	}
    public function getEventRowData($id)
	{
		$query = $this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t2.id as language_id,t4.name as city_name,t4.id as city_id')
        ->from('events t1')
        ->join('event_category t2', 't2.id = t1.category_id')    
        ->join('news_language t3', 't3.id = t1.language_id')   
        ->join('news_city t4', 't4.id = t1.city_id')   
        ->where('t1.id',$id) 
        ->get();
		return $query->row_array();
	}
	 public function getEventResultData($where)
	{
	    
			$query = $this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t2.id as language_id,t4.name as city_name,t2.id as city_id')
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

        if (!empty($_FILES['media']['name'])) {
            //upload images
            $_FILES['medias']['name'] = $_FILES['media']['name'];
            $_FILES['medias']['type'] = $_FILES['media']['type'];
            $_FILES['medias']['tmp_name'] = $_FILES['media']['tmp_name'];
            $_FILES['medias']['size'] = $_FILES['media']['size'];
            $_FILES['medias']['error'] = $_FILES['media']['error'];

            if ($this->upload->do_upload('medias')) {
                $image_data = $this->upload->data();

                $fileName = "events/" . $image_data['file_name'];
            }
            $data['media'] = $fileName;
            if (!empty($fileName))    
            {
                $cat_images = $this->model->getRowData('events',['id'=>$id]);
                $cat_image = ltrim($cat_images['media'], '/');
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
  
}

?>