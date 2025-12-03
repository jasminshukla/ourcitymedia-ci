<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event extends CI_Controller {


	public function allEvent()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                $response = [];
        		$event_cond = [];
                $cat_id = "";
				$language_id = "";
                if(isset($_REQUEST['city_id']))
                {
                    $cityData = $this->model->getRowData('news_city',['id'=>$_REQUEST['city_id']]);
                    $array['logo'] = 'assets/uploads/'.$cityData['icon'];
                    $array['facebook_url'] = $cityData['facebook_url'];
                    $array['insta_url'] = $cityData['insta_url'];
                    $event_cond = ['city_id'=>$_REQUEST['city_id']];
                }
				if(isset($_REQUEST['language_id']))
                {
					$language_id = $_REQUEST['language_id'];
                }
                if(isset($_REQUEST['category_id']))
                {
                    $cat_id = $_REQUEST['category_id'];
                }
        		$list = $this->website_model->getEventsResultData($event_cond,$cat_id,$language_id);
        		foreach($list as $key => $val)
        		{
        			if($val['media_type'] == 'image')
        			{
        				$media_url = base_url('assets/uploads/'.$val['media_url'].'');
        			}
        			else
        			{
        				$media_url = $val['media_url'];
        			}
        			$array = array(
        				'id' => $val['id'],
        				'category_id' => $val['category_id'],
        				'category_name' => $val['category_name'],
        				'city_id' => $val['city_id'],
        				'city_name' => $val['city_name'],
        				'language_id' => $val['language_id'],
        				'language_name' => $val['language_name'],
        				'title' => $val['title'],
        				'description' => $val['description'],
        				'media_type' => $val['media_type'],
        				'media_url' => $media_url,
        				'is_paid' => $val['is_paid'],
        				'amount' => $val['amount'],
						'url' => base_url('event-detail/'.$val['id'].''),
        				'created' => $val['created'],
        			);
        			if(isset($_REQUEST['user_id']))
					{
						$getEventSavedCount = $this->model->countData('saved_event',['user_id'=>$_REQUEST['user_id'],'event_id'=>$val['id']]);
						
						if($getEventSavedCount > 0){
								$array['saved'] = 'yes';
							}else{
								$array['saved'] = 'no';
							}
					}
        			array_push($response,$array);
        		}
        		echo json_encode(['list'=>$response]);
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
	public function event_by_id()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
        		if(isset($_REQUEST['id']))
        		{
        		    $response = [];
					$news_cond = [];
					$cat_id = "";
					$language_id = "";
					if(isset($_REQUEST['city_id']))
					{
						$cityData = $this->model->getRowData('news_city',['id'=>$_REQUEST['city_id']]);
						$response['logo'] = 'assets/uploads/'.$cityData['icon'];
						$response['facebook_url'] = $cityData['facebook_url'];
						$response['insta_url'] = $cityData['insta_url'];
						$news_cond = ['city_id'=>$_REQUEST['city_id']];
					}
					if(isset($_REQUEST['language_id']))
					{
						$language_id = $_REQUEST['language_id'];
					}
					if(isset($_REQUEST['category_id']))
					{
						$cat_id = $_REQUEST['category_id'];
					}
        			$data = $this->event_model->getEventRowData($_REQUEST['id'],$news_cond,$cat_id,$language_id);
        			if(!empty($data))
        			{
        			    if($data['media_type'] == 'image')
            			{
            				$media_url = base_url('assets/uploads/'.$data['media_url'].'');
            			}
            			else
            			{
            				$media_url = $data['media_url'];
            			}
            			$array = array(
            				'id' => $data['id'],
            				'category_id' => $data['category_id'],
            				'category_name' => $data['category_name'],
            				'city_id' => $data['city_id'],
            				'city_name' => $data['city_name'],
            				'language_id' => $data['language_id'],
            				'language_name' => $data['language_name'],
            				'title' => $data['title'],
            				'description' => $data['description'],
            				'media_type' => $data['media_type'],
            				'media_url' => $media_url,
            				'is_paid' => $data['is_paid'],
            				'amount' => $data['amount'],
							'url' => base_url('event-detail/'.$data['id'].''),
            				'created' => $data['created'],
            			);
        			    if(isset($_REQUEST['user_id']))
    					{
    						$getEventSavedCount = $this->model->countData('saved_event',['user_id'=>$_REQUEST['user_id'],'event_id'=>$data['id']]);
    						
    						if($getEventSavedCount > 0){
    								$array['saved'] = 'yes';
    							}else{
    								$array['saved'] = 'no';
    							}
    					}
    					array_push($response,$array);
        				echo json_encode(['return'=>true,'list'=>$response]);
        			}
        			else
        			{
        				echo json_encode(['return'=>false,'msg'=>'No data found']);
        			}
        		}
        		else
        		{
        			echo json_encode(['return'=>false,'msg'=>'`id` is required']);
        		}
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
	public function saveEvent()
    {
        if(isset($_POST['api_key']) && $_POST['api_key']!=='')
	    {
    	    if($_POST['api_key'] == get_setting()['api_key'])
    	    {
        		if(isset($_POST['user_id']) && $_POST['user_id'] !== '' && isset($_POST['event_id']) && $_POST['event_id'] !== '')
        		{
					if(isset($_POST['is_save']) && $_POST['is_save'] == 'true'){
						$countSavedEvent = $this->model->countData('saved_event',['user_id'=>$_POST['user_id'],'event_id'=>$_POST['event_id']]);
						$array = array(
							'user_id' => $_POST['user_id'],
							'event_id' => $_POST['event_id'],
						);
						if($countSavedEvent > 0)
						{
							echo json_encode(['return'=>false,'msg'=>'Event already saved']);
						}
						else
						{
							if($this->model->add('saved_event',$array))
							{
								echo json_encode(['return'=>true,'msg'=>'Event saved successfully..']);
							}
						}
					}
					else if(isset($_POST['is_save']) && $_POST['is_save'] == 'false')
					{
						if($this->model->deleteData('saved_event',['user_id'=>$_POST['user_id'],'event_id'=>$_POST['event_id']]))
						{
							echo json_encode(['return'=>true,'msg'=>'Event unsaved successfully..']);
						}
					}
					else
					{
						echo json_encode(['return'=>false,'msg'=>'`is_save` is required']);
					}
        		}
        		else
                {
                    echo json_encode(['return'=>false,'msg'=>'`user_id`,`event_id` is required']);
                }
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
	public function getSavedEvent()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
				if(isset($_REQUEST['user_id']) && $_REQUEST['user_id']!=='')
    	    	{
					$response = [];
					$list = $this->event_model->getSavedEventResultData($_REQUEST['user_id']);
					
					foreach($list as $key => $val)
					{
					    if($val['media_type'] == 'image')
            			{
            				$media_url = base_url('assets/uploads/'.$val['media_url'].'');
            			}
            			else
            			{
            				$media_url = $val['media_url'];
            			}
						// $array = array(
						// 	'id' => $val['id'],
						// 	'user_id' => $val['user_id'],
						// 	'event_id' => $val['event_id'],
						// 	'username' => $val['username'],
						// 	'event_title' => $val['event_title'],
            			// 	'description' => $val['description'],
            			// 	'media_type' => $val['media_type'],
            			// 	'media_url' => $media_url,
            			// 	'is_paid' => $val['is_paid'],
            			// 	'amount' => $val['amount'],
						// 	'created' => $val['created'],
						// );
						$array = array(
							'id' => $val['event_id'],
							'category_id' => $val['category_id'],
							'category_name' => $val['category_name'],
							'city_id' => $val['city_id'],
							'city_name' => $val['city_name'],
							'language_id' => $val['language_id'],
							'language_name' => $val['language_name'],
							'title' => $val['event_title'],
							'description' => $val['description'],
							'media_type' => $val['media_type'],
							'media_url' => $media_url,
							'is_paid' => $val['is_paid'],
							'amount' => $val['amount'],
							'url' => base_url('event-detail/'.$val['id'].''),
							'created' => $val['created'],
						);
						$getEventSavedCount = $this->model->countData('saved_event',['user_id'=>$_REQUEST['user_id'],'event_id'=>$val['event_id']]);
						
						if($getEventSavedCount > 0){
							$array['saved'] = 'yes';
						}else{
							$array['saved'] = 'no';
						}
						array_push($response,$array);
					}
					echo json_encode(['return'=>true,'list'=>$response]);
				}
				else
				{
					echo json_encode(['return'=>false,'msg'=>'user_id is required']);
				}
    	    }
    	    else
    		{
                echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    		}
	    }
	    else
		{
            echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
		}
    }
}
