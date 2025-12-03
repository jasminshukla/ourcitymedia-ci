<?php


class Website_model extends CI_Model
{
    public function getNewsResultData($cond=false,$cat_id=false,$language_id=false,$limit=false,$order_by=false)
	{
		$this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t4.name as city_name,t4.id as city_id')
        ->from('news t1')
        ->join('news_category t2', 't2.id = t1.category_id AND t2.is_disable = 0','left')    
        ->join('news_language t3', 't3.id = t1.language_id AND t3.is_disable = 0','left')   
        ->join('news_city t4', 't4.id = t1.city_id AND t4.is_disable = 0','left')   
        ->where(['t1.is_hidden'=>0]);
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
            $this->db->or_where('t1.city_id','');
        }
        if($limit !== false)
        {
            $this->db->limit($limit,0);
        }
        if($order_by !== false)
        {
            $this->db->order_by('t1.id',$order_by);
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
    public function getAdvertisementRowData()
	{
		$query = $this->db
        ->select('t1.*,t2.slot_name,t3.name as advertiser_name')
        ->from('advertisement t1')
        ->join('advertisement_slot t2', 't2.id = t1.slot_id','left')    
        ->join('advertiser t3', 't3.id = t1.advertiser_id','left')   
        ->where(['t1.is_suspended'=>0,'t2.is_hidden'=>0])
        ->order_by('rand()')
        ->get();
		return $query->row_array();
	}
    public function getArticleResultData($cond=false,$order_by=false,$article_language=null)
	{
		$this->db
        ->select('t1.*,t3.name as language_name,t4.name as city_name,t4.id as city_id')
        ->from('article t1')
        ->join('news_language t3', 't3.id = t1.language_id','left')   
        ->join('news_city t4', 't4.id = t1.city_id','left')   
        ->where(['t1.is_hidden'=>0,'t4.is_disable'=>0]);
        if($cond !== false)
        {
            $this->db->where($cond);
        }
        if($article_language !== null && $article_language !== '') 
        {
            $this->db->where('t1.language_id',$article_language);
        }
        if($order_by !== false)
        {
            $this->db->order_by('t1.id',$order_by);
        }
        $this->db->limit('10,0');
        $query = $this->db->get();
		return $query->result_array();
	}
	public function getRandomNewsData($cond=false)
	{
		$this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t4.name as city_name,t4.id as city_id')
        ->from('news t1')
        ->join('news_category t2', 't2.id = t1.category_id AND t2.is_disable = 0','left')    
        ->join('news_language t3', 't3.id = t1.language_id AND t3.is_disable = 0','left')   
        ->join('news_city t4', 't4.id = t1.city_id AND t4.is_disable = 0','left')   
        ->where(['t1.is_hidden'=>0]);
        if($cond !== false)
        {
            $this->db->where($cond);
        }
        $this->db->order_by('t1.id','DESC');
        $query = $this->db->get();
		return $query->result_array();
	}
    public function getLatestNewsRowData($cond=false)
	{
		$this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t4.name as city_name,t4.id as city_id')
        ->from('news t1')
        ->join('news_category t2', 't2.id = t1.category_id AND t2.is_disable = 0','left')    
        ->join('news_language t3', 't3.id = t1.language_id AND t3.is_disable = 0','left')   
        ->join('news_city t4', 't4.id = t1.city_id AND t4.is_disable = 0','left')   
        ->where(['t1.is_hidden'=>0]);
        if($cond !== false)
        {
            $this->db->where($cond);
        }
        $this->db->order_by('id','DESC');
        $query = $this->db->get();
		return $query->row_array();
	}
    public function getLatestNewsResultData($cond=false)
	{
		$this->db
        ->select('t1.*,t2.name as category_name,t2.id as category_id,t3.name as language_name,t4.name as city_name,t4.id as city_id')
        ->from('news t1')
        ->join('news_category t2', 't2.id = t1.category_id AND t2.is_disable = 0','left')    
        ->join('news_language t3', 't3.id = t1.language_id AND t3.is_disable = 0','left')   
        ->join('news_city t4', 't4.id = t1.city_id AND t4.is_disable = 0','left')   
        ->where(['t1.is_hidden'=>0]);
        if($cond !== false)
        {
            $this->db->where($cond);
        }
        $this->db->order_by('id','DESC');
        $this->db->limit('4,0');
        $query = $this->db->get();
		return $query->result_array();
	}
    public function getBreakingResultData($cond=false)
	{
		$this->db
        ->select('t1.*')
        ->from('news t1')
        ->join('news_category t2', 't2.id = t1.category_id AND t2.is_disable = 0','left')    
        ->join('news_language t3', 't3.id = t1.language_id AND t3.is_disable = 0','left')   
        ->join('news_city t4', 't4.id = t1.city_id AND t4.is_disable = 0','left')   
        ->where(['t1.is_hidden'=>0,'is_breaking'=>1]);
        $this->db->order_by('t1.id','DESC');
        if($cond !== false)
        {
            $this->db->where($cond);
        }
        $query = $this->db->get();
		return $query->result_array();
	}
}

?>