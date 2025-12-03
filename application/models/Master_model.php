<?php


class Master_model extends CI_Model
{
    //News Category
	public function addNewsCategory($data)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/news_category';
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
                    'source_image' =>  './assets/uploads/news_category/'. $image_data['file_name'],
                    'width' => 350,
                    'height' => 70,
                    'maintain_ratio' => FALSE,
                    'new_image' =>  './assets/uploads/news_category/'. $image_data['file_name'],

                );
                $this->load->library('image_lib');
                $this->image_lib->initialize($config2);
                $this->image_lib->resize();
                $this->image_lib->clear();
                $fileName = "news_category/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
        } else {
            $data['icon'] = "";
        }
        if (!empty($fileName))
        {  
            return $this->db->insert('news_category', $data);
        }
	}
    public function updateNewsCategory($data,$id)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/news_category';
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
                    'source_image' =>  './assets/uploads/news_category/'. $image_data['file_name'],
                    'width' => 350,
                    'height' => 70,
                    'maintain_ratio' => FALSE,
                    'new_image' =>  './assets/uploads/news_category/'. $image_data['file_name'],

                );
                $this->load->library('image_lib');
                $this->image_lib->initialize($config2);
                $this->image_lib->resize();
                $this->image_lib->clear();
                $fileName = "news_category/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
            if (!empty($fileName))    
            {
                $cat_images = $this->model->getRowData('news_category',['id'=>$id]);
                $cat_image = ltrim($cat_images['icon'], '/');
                if(is_file('./assets/uploads/'.$cat_image))
                {
                    unlink('./assets/uploads/'.$cat_image);
                }
            }
        } 
        return $this->db->where('id', $id)->update('news_category', $data); 
	}
    public function deleteNewsCategory($id)
    {
        $cat_images = $this->model->getRowData('news_category',['id'=>$id]);
        $cat_image = ltrim($cat_images['icon'], '/');
        if(is_file('./assets/uploads/'.$cat_image))
        {
            unlink('./assets/uploads/'.$cat_image);
        }
		return $this->db->where('id', $id)->delete('news_category');
	}
    //End News Category

    //News Language
	public function addNewsLanguage($data)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/news_language';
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

                $fileName = "news_language/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
        } else {
            $data['icon'] = "";
        }
        // if (!empty($fileName))
        // {  
            return $this->db->insert('news_language', $data);
        // }
	}
    public function updateNewsLanguage($data,$id)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/news_language';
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

                $fileName = "news_language/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
            if (!empty($fileName))    
            {
                $cat_images = $this->model->getRowData('news_language',['id'=>$id]);
                $cat_image = ltrim($cat_images['icon'], '/');
                if(is_file('./assets/uploads/'.$cat_image))
                {
                    unlink('./assets/uploads/'.$cat_image);
                }
            }
        } 
        return $this->db->where('id', $id)->update('news_language', $data); 
	}
    public function deleteNewsLanguage($id)
    {
        $cat_images = $this->model->getRowData('news_language',['id'=>$id]);
        $cat_image = ltrim($cat_images['icon'], '/');
        if(is_file('./assets/uploads/'.$cat_image))
        {
            unlink('./assets/uploads/'.$cat_image);
        }
		return $this->db->where('id', $id)->delete('news_language');
	}
    //End News Language

    //News City
	public function addNewsCity($data)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/news_city';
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

                $fileName = "news_city/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
        } else {
            $data['icon'] = "";
        }
        if (!empty($fileName))
        {  
            return $this->db->insert('news_city', $data);
        }
	}
    public function updateNewsCity($data,$id)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/news_city';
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

                $fileName = "news_city/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
            if (!empty($fileName))    
            {
                $cat_images = $this->model->getRowData('news_city',['id'=>$id]);
                $cat_image = ltrim($cat_images['icon'], '/');
                if(is_file('./assets/uploads/'.$cat_image))
                {
                    unlink('./assets/uploads/'.$cat_image);
                }
            }
        } 
        return $this->db->where('id', $id)->update('news_city', $data); 
	}
    public function deleteNewsCity($id)
    {
        $cat_images = $this->model->getRowData('news_city',['id'=>$id]);
        $cat_image = ltrim($cat_images['icon'], '/');
        if(is_file('./assets/uploads/'.$cat_image))
        {
            unlink('./assets/uploads/'.$cat_image);
        }
		return $this->db->where('id', $id)->delete('news_city');
	}
    //End News City

    //News Reaction
	public function addNewsReaction($data)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/news_reaction';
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

                $fileName = "news_reaction/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
        } else {
            $data['icon'] = "";
        }
        if (!empty($fileName))
        {  
            return $this->db->insert('news_reaction', $data);
        }
	}
    public function updateNewsReaction($data,$id)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/news_reaction';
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

                $fileName = "news_reaction/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
            if (!empty($fileName))    
            {
                $cat_images = $this->model->getRowData('news_reaction',['id'=>$id]);
                $cat_image = ltrim($cat_images['icon'], '/');
                if(is_file('./assets/uploads/'.$cat_image))
                {
                    unlink('./assets/uploads/'.$cat_image);
                }
            }
        } 
        return $this->db->where('id', $id)->update('news_reaction', $data); 
	}
    public function deleteNewsReaction($id)
    {
        $cat_images = $this->model->getRowData('news_reaction',['id'=>$id]);
        $cat_image = ltrim($cat_images['icon'], '/');
        if(is_file('./assets/uploads/'.$cat_image))
        {
            unlink('./assets/uploads/'.$cat_image);
        }
		return $this->db->where('id', $id)->delete('news_reaction');
	}
    //End News Reaction

    //Event Category
	public function addEventCategory($data)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/event_category';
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

                $fileName = "event_category/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
        } else {
            $data['icon'] = "";
        }
        // if (!empty($fileName))
        // {  
            return $this->db->insert('event_category', $data);
        // }
	}
    public function updateEventCategory($data,$id)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/event_category';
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

                $fileName = "event_category/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
            if (!empty($fileName))    
            {
                $cat_images = $this->model->getRowData('event_category',['id'=>$id]);
                $cat_image = ltrim($cat_images['icon'], '/');
                if(is_file('./assets/uploads/'.$cat_image))
                {
                    unlink('./assets/uploads/'.$cat_image);
                }
            }
        } 
        return $this->db->where('id', $id)->update('event_category', $data); 
	}
    public function deleteEventCategory($id)
    {
        $cat_images = $this->model->getRowData('event_category',['id'=>$id]);
        $cat_image = ltrim($cat_images['icon'], '/');
        if(is_file('./assets/uploads/'.$cat_image))
        {
            unlink('./assets/uploads/'.$cat_image);
        }
		return $this->db->where('id', $id)->delete('event_category');
	}
    //End Event Category
    public function addAuthor($data)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/author';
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

                $fileName = "author/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
        } else {
            $data['icon'] = "";
        }
        // if (!empty($fileName))
        // {  
            return $this->db->insert('author', $data);
        // }
	}
    public function updateAuthor($data,$id)
	{
		$config['file_name'] = rand(10000, 10000000000);
        $config['upload_path'] = './assets/uploads/author';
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

                $fileName = "author/" . $image_data['file_name'];
            }
            $data['icon'] = $fileName;
            if (!empty($fileName))    
            {
                $cat_images = $this->model->getRowData('author',['id'=>$id]);
                $cat_image = ltrim($cat_images['icon'], '/');
                if(is_file('./assets/uploads/'.$cat_image))
                {
                    unlink('./assets/uploads/'.$cat_image);
                }
            }
        } 
        return $this->db->where('id', $id)->update('author', $data); 
	}
}

?>