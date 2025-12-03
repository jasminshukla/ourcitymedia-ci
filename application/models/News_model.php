<?php


class News_model extends CI_Model
{
	public function getNews($where=null,$limit=null,$start=null)
	{
		$this->db
        ->select('t1.*,t3.name as language_name,t3.id as language_id,t4.name as city_name,t4.id as city_id,t5.name as author_name')
        ->from('news t1')   
        ->join('news_language t3', 't3.id = t1.language_id','left')   
        ->join('news_city t4', 't4.id = t1.city_id','left')    
        ->join('author t5', 't5.id = t1.author_id','left')   
        ->order_by('t1.created','DESC')
        ->where('t1.category_id!=',0);
        if(isset($limit) && $limit!==null){
        $this->db->limit($limit,$start);
        }
       
        if(isset($where) && $where!==null){
            $this->db->where($where);
        } 
        $query = $this->db->get();
		return $query->result_array();
	}
    public function getImportedNews($where=null)
	{
		$this->db
        ->select('t1.*,t3.name as language_name,t3.id as language_id,t4.name as city_name,t4.id as city_id,t5.name as author_name')
        ->from('news t1')   
        ->join('news_language t3', 't3.id = t1.language_id','left')   
        ->join('news_city t4', 't4.id = t1.city_id','left')    
        ->join('author t5', 't5.id = t1.author_id','left')   
        ->order_by('t1.created','DESC')
        ->where('t1.category_id' , 0);
        // ->limit(3200,0);
        if(isset($where) && $where!==null){
            $this->db->where($where);
        } 
        $query = $this->db->get();
		return $query->result_array();
	}
    public function getNewsRowData($id,$cond=false,$cat_id=false,$language_id=false)
	{
		$this->db
        ->select('t1.*,t1.category_id as cids,t2.name as category_name,t2.id as category_id,t3.name as language_name,t4.name as city_name,t4.id as city_id,t5.name as author_name,t5.insta_url,t5.fb_url,t5.twitter_url,t5.youtube_url')
        ->from('news t1')
        ->join('news_category t2', 't2.id = t1.category_id','left')    
        ->join('news_language t3', 't3.id = t1.language_id','left')   
        ->join('news_city t4', 't4.id = t1.city_id','left')   
        ->join('author t5', 't5.id = t1.author_id','left')   
        ->where('t1.id',$id) ;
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
		public function getNewsData($cond)
	{
		$query = $this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t2.id as language_id,t4.name as city_name,t2.id as city_id,t5.name as author_name,t5.insta_url,t5.fb_url,t5.twitter_url,t5.youtube_url')
        ->from('news t1')
        ->join('news_category t2', 't2.id = t1.category_id','left')    
        ->join('news_language t3', 't3.id = t1.language_id','left')   
        ->join('news_city t4', 't4.id = t1.city_id','left')  
        ->join('author t5', 't5.id = t1.author_id','left')   
        ->where($cond)  
        ->order_by('t1.created','DESC')
        ->get();
		return $query->result_array();
	}
	public function addNews($data)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/news';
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
                    'source_image' =>  './assets/uploads/news/'. $image_data['file_name'],
                    // 'width' => 700,
                    // 'height' => 500,
                    'width' => 400,
                    'height' => 285,
                    'maintain_ratio' => FALSE,
                    'new_image' =>  './assets/uploads/news/'. $image_data['file_name'],

                );
                $this->load->library('image_lib');
                $this->image_lib->initialize($config2);
                $this->image_lib->resize();
                $this->image_lib->clear();
                $fileName = "news/" . $image_data['file_name'];
            }
            $data['media_url'] = $fileName;
        } else {
            $data['media_url'] = "";
        }
        if (!empty($fileName))
        {  
            // return $this->db->insert('news', $data);
        }
         return $this->db->insert('news', $data);
	}
    public function updateNews($data,$id)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/news';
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
                    'source_image' =>  './assets/uploads/news/'. $image_data['file_name'],
                    // 'width' => 700,
                    // 'height' => 500,
                    'width' => 400,
                    'height' => 285,
                    'maintain_ratio' => FALSE,
                    'new_image' =>  './assets/uploads/news/'. $image_data['file_name'],

                );
                $this->load->library('image_lib');
                $this->image_lib->initialize($config2);
                $this->image_lib->resize();
                $this->image_lib->clear();
                $fileName = "news/" . $image_data['file_name'];
            }
            $data['media_url'] = $fileName;
            if (!empty($fileName))    
            {
                $cat_images = $this->model->getRowData('news',['id'=>$id]);
                $cat_image = ltrim($cat_images['media_url'], '/');
                if(is_file('./assets/uploads/'.$cat_image))
                {
                    unlink('./assets/uploads/'.$cat_image);
                }
            }
        } 
        return $this->db->where('id', $id)->update('news', $data); 
	}
    public function deleteNews($id)
    {
        $cat_images = $this->model->getRowData('news',['id'=>$id]);
        $cat_image = ltrim($cat_images['media'], '/');
        if(is_file('./assets/uploads/'.$cat_image))
        {
            unlink('./assets/uploads/'.$cat_image);
        }
		return $this->db->where('id', $id)->delete('news');
	}

    //API
    public function getNewsResultData($where)
	{
		$query = $this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t3.id as language_id,t4.name as city_name,t4.id as city_id,t5.name as author_name')
        ->from('news t1')
        ->join('news_category t2', 't2.id = t1.category_id','left')    
        ->join('news_language t3', 't3.id = t1.language_id','left')   
        ->join('news_city t4', 't4.id = t1.city_id','left')   
        ->join('author t5', 't5.id = t1.author_id','left')   
        ->where($where) 
        ->order_by('t1.created','DESC')
        ->get();
		return $query->result_array();
	}
    public function getSavedNewsResultData($user_id)
	{
		$query = $this->db
        ->select('t1.news_id,t1.created,t3.title as news_title,t3.description,t3.media_type,t3.media_url,t3.is_breaking,t4.name as category_name,t4.id as category_id,t5.name as language_name,t5.id as language_id,t6.name as city_name,t6.id as city_id')
        ->from('saved_news t1')   
        ->join('news t3', 't3.id = t1.news_id')    
        ->join('news_category t4', 't4.id = t3.category_id')    
        ->join('news_language t5', 't5.id = t3.language_id')   
        ->join('news_city t6', 't6.id = t3.city_id')   
        ->where('t1.user_id',$user_id)
        ->get();
		return $query->result_array();
	}
    
  
}

?>