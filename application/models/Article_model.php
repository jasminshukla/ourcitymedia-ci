<?php


class Article_model extends CI_Model
{
	public function getArticleResultData()
	{
	    $query = $this->db
        ->select('t1.*,t3.name as language_name,t3.id as language_id,t4.name as city_name,t4.id as city_id,t5.name as author_name')
        ->from('article t1')
        ->join('news_language t3', 't3.id = t1.language_id','left')   
        ->join('news_city t4', 't4.id = t1.city_id','left')  
        ->join('author t5', 't5.id = t1.author_id','left')   
        ->order_by('t1.id','DESC')        
        ->get();
        return $query->result_array();
	}
    public function getArticleRowData($id)
	{
	    $query = $this->db
        ->select('t1.*,t3.name as language_name,t3.id as language_id,t4.name as city_name,t4.id as city_id,t5.name as author_name')
        ->from('article t1')
        ->join('news_language t3', 't3.id = t1.language_id','left')   
        ->join('news_city t4', 't4.id = t1.city_id','left')  
        ->join('author t5', 't5.id = t1.author_id','left')    
        ->where('t1.id',$id)   
        ->get();
        return $query->row_array();
	}
    public function addArticle($data)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/article';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!empty($_FILES['icon']['name'])) {
            //upload images
            $_FILES['icons']['name'] = $_FILES['icon']['name'];
            $_FILES['icons']['type'] = $_FILES['icon']['type'];
            $_FILES['icons']['tmp_name'] = $_FILES['icon']['tmp_name'];
            $_FILES['icons']['size'] = $_FILES['icon']['size'];
            $_FILES['icons']['error'] = $_FILES['icon']['error'];

            if ($this->upload->do_upload('icons')) {
                $image_data = $this->upload->data();
                $config2 = array(
                    'image_library' => 'gd2', //get original image
                    'source_image' =>  './assets/uploads/article/'. $image_data['file_name'],
                    'width' => 1500,
                    'height' => 800,
                    'maintain_ratio' => FALSE,
                    'new_image' =>  './assets/uploads/article/'. $image_data['file_name'],

                );
                $this->load->library('image_lib');
                $this->image_lib->initialize($config2);
                $this->image_lib->resize();
                $this->image_lib->clear();
                $fileName = "article/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
        } else {
            $data['icon'] = "";
        }
        if (!empty($fileName))
        {  
            // return $this->db->insert('news', $data);
        }
         return $this->db->insert('article', $data);
	}
    public function updateArticle($data,$id)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/article';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!empty($_FILES['icon']['name'])) {
            //upload images
            $_FILES['icons']['name'] = $_FILES['icon']['name'];
            $_FILES['icons']['type'] = $_FILES['icon']['type'];
            $_FILES['icons']['tmp_name'] = $_FILES['icon']['tmp_name'];
            $_FILES['icons']['size'] = $_FILES['icon']['size'];
            $_FILES['icons']['error'] = $_FILES['icon']['error'];

            if ($this->upload->do_upload('icons')) {
                $image_data = $this->upload->data();
                $config2 = array(
                    'image_library' => 'gd2', //get original image
                    'source_image' =>  './assets/uploads/article/'. $image_data['file_name'],
                    'width' => 1500,
                    'height' => 800,
                    'maintain_ratio' => FALSE,
                    'new_image' =>  './assets/uploads/article/'. $image_data['file_name'],

                );
                $this->load->library('image_lib');
                $this->image_lib->initialize($config2);
                $this->image_lib->resize();
                $this->image_lib->clear();
                $fileName = "article/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
            if (!empty($fileName))    
            {
                $cat_images = $this->model->getRowData('article',['id'=>$id]);
                if($cat_images['icon'])
                {
                    $cat_image = ltrim($cat_images['icon'], '/');
                    if(is_file('./assets/uploads/'.$cat_image))
                    {
                        unlink('./assets/uploads/'.$cat_image);
                    }
                }
                
            }
        } 
        return $this->db->where('id', $id)->update('article', $data); 
	}
  
}

?>