<?php


class Website_model extends CI_Model
{
    public function getNewsResultData($cond=false,$cat_id=false,$language_id=false,$limit=false,$order_by=false,$offset=false,$page_limit=false,$city_cond=null)
	{
		$this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t4.name as city_name,t4.id as city_id,t5.name as author_name')
        ->from('news t1')
        ->join('news_category t2', 't2.id = t1.category_id AND t2.is_disable = 0','left')    
        ->join('news_language t3', 't3.id = t1.language_id AND t3.is_disable = 0','left')   
        ->join('news_city t4', 't4.id = t1.city_id AND t4.is_disable = 0','left')    
        ->join('author t5', 't5.id = t1.author_id','left')  
        ->where(['t1.is_hidden'=>0,'t1.is_approve'=>1]);
        if($cat_id !== false && $cat_id !== '')
        {
            $this->db->where('find_in_set("'.$cat_id.'", t1.category_id)');
        }
        if($language_id !== false && $language_id !== '')
        {
            $this->db->where('t1.language_id',$language_id);
        }
        if($city_cond !== null && $city_cond !== '') 
        {
            $this->db->where_in('t1.city_id',$city_cond);
        }
        if($cond !== false)
        {
            $this->db->where($cond);
            // $this->db->or_where('t1.city_id','');
        }
        if($limit !== false)
        {
            $this->db->limit($limit,0);
        }
        if($offset !== false)
        {
            $this->db->limit($page_limit,$offset);
        }
        if($order_by !== false)
        {
            $this->db->order_by('t1.created',$order_by);
        }
        $query = $this->db->get();
		return $query->result_array();
	}
    public function getEventsResultData($cond=false,$cat_id=false,$language_id=false)
	{
		$this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t4.name as city_name,t4.id as city_id')
        ->from('events t1')
        ->join('event_category t2', 't2.id = t1.category_id')    
        ->join('news_language t3', 't3.id = t1.language_id')   
        ->join('news_city t4', 't4.id = t1.city_id')   
        ->where(['t1.is_hidden'=>0,'t4.is_disable'=>0]);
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
		return $query->result_array();
	}
    public function getSliderAdvertisementRowData()
	{
		$query = $this->db
        ->select('t1.*,t2.slot_name,t3.name as advertiser_name')
        ->from('advertisement t1')
        ->join('advertisement_slot t2', 't2.id = t1.slot_id','left')    
        ->join('advertiser t3', 't3.id = t1.advertiser_id','left')   
        ->where(['t1.is_suspended'=>0,'t2.is_hidden'=>0,'t2.id'=>3])
        ->order_by('rand()')
        ->get();
		return $query->row_array();
	}
    public function getDetailAdvertisementRowData()
	{
		$query = $this->db
        ->select('t1.*,t2.slot_name,t3.name as advertiser_name')
        ->from('advertisement t1')
        ->join('advertisement_slot t2', 't2.id = t1.slot_id','left')    
        ->join('advertiser t3', 't3.id = t1.advertiser_id','left')   
        ->where(['t1.is_suspended'=>0,'t2.is_hidden'=>0,'t2.id'=>1])
        ->order_by('rand()')
        ->get();
		return $query->row_array();
	}
    public function getNewsAdvertisementRowData()
	{
		$query = $this->db
        ->select('t1.*,t2.slot_name,t3.name as advertiser_name')
        ->from('advertisement t1')
        ->join('advertisement_slot t2', 't2.id = t1.slot_id','left')    
        ->join('advertiser t3', 't3.id = t1.advertiser_id','left')   
        ->where(['t1.is_suspended'=>0,'t2.is_hidden'=>0,'t2.id'=>2])
        ->order_by('rand()')
        ->get();
		return $query->row_array();
	}
    
    public function getArticleResultData($cond=false,$order_by=false,$article_language=null,$city_cond=null)
	{
		$this->db
        ->select('t1.*,t3.name as language_name,t4.name as city_name,t4.id as city_id')
        ->from('article t1')
        ->join('news_language t3', 't3.id = t1.language_id','left')   
        ->join('news_city t4', 't4.id = t1.city_id','left')   
        ->where(['t1.is_hidden'=>0]);
        if($cond !== false)
        {
            $this->db->where($cond);
            // $this->db->or_where('t1.city_id','');
        }
        if($article_language !== null && $article_language !== '') 
        {
            $this->db->where('t1.language_id',$article_language);
        }
        if($city_cond !== null && $city_cond !== '') 
        {
            $this->db->where_in('t1.city_id',$city_cond);
        }
        if($order_by !== false)
        {
            $this->db->order_by('t1.id',$order_by);
        }
        $this->db->limit('10,0');
        $query = $this->db->get();
		return $query->result_array();
	}
	public function getRandomNewsData($cond=false,$city_cond=null)
	{
		$this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t4.name as city_name,t4.id as city_id,t5.name as author_name')
        ->from('news t1')
        ->join('news_category t2', 't2.id = t1.category_id AND t2.is_disable = 0','left')    
        ->join('news_language t3', 't3.id = t1.language_id AND t3.is_disable = 0','left')   
        ->join('news_city t4', 't4.id = t1.city_id AND t4.is_disable = 0','left')
        ->join('author t5', 't5.id = t1.author_id','left')      
        ->where(['t1.is_hidden'=>0,'t1.is_approve'=>1]);
        if($cond !== false)
        {
            $this->db->where($cond);
            // $this->db->or_where('t1.city_id','');
        }
        if($city_cond !== null && $city_cond !== '') 
        {
            $this->db->where_in('t1.city_id',$city_cond);
        }
        $this->db->order_by('t1.created','DESC');
        $query = $this->db->get();
		return $query->result_array();
	}
    public function getLatestNewsRowData($cond=false)
	{
		$this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t4.name as city_name,t4.id as city_id,t5.name as author_name')
        ->from('news t1')
        ->join('news_category t2', 't2.id = t1.category_id AND t2.is_disable = 0','left')    
        ->join('news_language t3', 't3.id = t1.language_id AND t3.is_disable = 0','left')   
        ->join('news_city t4', 't4.id = t1.city_id AND t4.is_disable = 0','left')   
        ->join('author t5', 't5.id = t1.author_id','left')   
        ->where(['t1.is_hidden'=>0,'t1.is_approve'=>1]);
        if($cond !== false)
        {
            $this->db->where($cond);
            // $this->db->or_where('t1.city_id','');
        }
        $this->db->order_by('t1.created','DESC');
        $query = $this->db->get();
		return $query->row_array();
	}
    public function getLatestNewsResultData($cond=false,$city_cond=null)
	{
		$this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t4.name as city_name,t4.id as city_id,t5.name as author_name')
        ->from('news t1')
        ->join('news_category t2', 't2.id = t1.category_id AND t2.is_disable = 0','left')    
        ->join('news_language t3', 't3.id = t1.language_id AND t3.is_disable = 0','left')   
        ->join('news_city t4', 't4.id = t1.city_id AND t4.is_disable = 0','left')   
        ->join('author t5', 't5.id = t1.author_id','left')   
        ->where(['t1.is_hidden'=>0,'t1.is_approve'=>1]);
        if($cond !== false)
        {
            $this->db->where($cond);
            // $this->db->or_where('t1.city_id','');
        }
        if($city_cond !== null && $city_cond !== '') 
        {
            $this->db->where_in('t1.city_id',$city_cond);
        }
        $this->db->order_by('t1.created','DESC');
        $this->db->limit('4,0');
        $query = $this->db->get();
		return $query->result_array();
	}
    public function getBreakingResultData($cond=false,$city_cond=null,$limit=false)
	{
		$this->db
        ->select('t1.*,t5.name as author_name')
        ->from('news t1')
        ->join('news_category t2', 't2.id = t1.category_id AND t2.is_disable = 0','left')    
        ->join('news_language t3', 't3.id = t1.language_id AND t3.is_disable = 0','left')   
        ->join('news_city t4', 't4.id = t1.city_id AND t4.is_disable = 0','left')   
        ->join('author t5', 't5.id = t1.author_id','left')   
        ->where(['t1.is_hidden'=>0,'is_breaking'=>1,'t1.is_approve'=>1]);
        $this->db->order_by('t1.created','DESC');
        if($cond !== false)
        {
            $this->db->where($cond);
            // $this->db->or_where('t1.city_id','');
        }
        if($city_cond !== null && $city_cond !== '') 
        {
            $this->db->where_in('t1.city_id',$city_cond);
        }
        if($limit !== false)
        {
            $this->db->limit($limit,0);
        }
        $query = $this->db->get();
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
    public function getAuthorNewsResultData($author_id,$city_cond=null)
	{
		$this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t4.name as city_name,t4.id as city_id,t5.name as author_name')
        ->from('news t1')
        ->join('news_category t2', 't2.id = t1.category_id AND t2.is_disable = 0','left')    
        ->join('news_language t3', 't3.id = t1.language_id AND t3.is_disable = 0','left')   
        ->join('news_city t4', 't4.id = t1.city_id AND t4.is_disable = 0','left')    
        ->join('author t5', 't5.id = t1.author_id','left')  
        ->order_by('t1.created','DESC')
        ->where(['t1.is_hidden'=>0,'t1.author_id'=>$author_id,'t1.is_approve'=>1]);
        if($city_cond !== null && $city_cond !== '') 
        {
            $this->db->where_in('t1.city_id',$city_cond);
        }
        $query = $this->db->get();
		return $query->result_array();
	}
    public function getLatestEventsResultData($cond=false,$city_cond=null)
	{
		$this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t4.name as city_name,t4.id as city_id')
        ->from('events t1')
        ->join('event_category t2', 't2.id = t1.category_id')    
        ->join('news_language t3', 't3.id = t1.language_id')   
        ->join('news_city t4', 't4.id = t1.city_id')   
        ->where(['t1.is_hidden'=>0,'t4.is_disable'=>0])
        ->limit(10,0);
        $this->db->order_by('t1.id','DESC');
        if($cond !== false)
        {
            $this->db->where($cond);
            // $this->db->or_where('t1.city_id','');
        }
        if($city_cond !== null && $city_cond !== '') 
        {
            $this->db->where_in('t1.city_id',$city_cond);
        }
        $query = $this->db->get();
		return $query->result_array();
	}
    public function getUserEventsResultData()
	{
		$this->db
        ->select('t1.*,t2.title as event_title,t3.type as event_type')
        ->from('event_attendee t1')
        ->join('events t2', 't2.id = t1.event_id')    
        ->join('event_type t3', 't3.id = t1.event_types')  
        ->where('t1.user_id',$this->session->userdata('user_id'));
        $query = $this->db->get();
		return $query->result_array();
	}
}

?>