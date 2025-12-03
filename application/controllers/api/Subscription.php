<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subscription extends CI_Controller {

    public function subscriptionPlansByVendorId()
    {
        if(isset($_REQUEST['api_key']) && $_REQUEST['api_key']!=='')
	    {
    	    if($_REQUEST['api_key'] == get_setting()['api_key'])
    	    {
                if(isset($_REQUEST['vendor_id']) && $_REQUEST['vendor_id']!=='')
	            {
                    $response = [];
                    $list = $this->model->getResultData('subscription_plans',['vendor_id'=>$_REQUEST['vendor_id'],'is_disable'=>0]);
                    if(!empty($list)){
                        foreach($list as $key => $val)
                        {
                            $array = array(
                                'id' => $val['id'],
                                'vendor_id' => $val['vendor_id'],
                                'plan_name' => $val['name'],
                                'plan_duration' => $val['duration'],
                                'plan_amount' => $val['amount'],
                            );
                            
                            array_push($response,$array);
                        }
                        echo json_encode(['return'=>true,'list'=>$response]);
                    }
                    else
                    {
                        echo json_encode(['return'=>false,'msg'=>'No plans found!!']);
                    }
                    
                }
                else
                {
                    echo json_encode(['return'=>false,'msg'=>'`vendor_id` is required']);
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
    
    // public function addVendorSubscription()
    // {
    //     if(isset($_POST['api_key']) && $_POST['api_key']!=='')
	//     {
    // 	    if($_POST['api_key'] == get_setting()['api_key'])
    // 	    {
    //             if(isset($_POST['mobile']) && $_POST['mobile']!=='' && isset($_POST['plan_id']) && $_POST['plan_id']!=='' && isset($_POST['vendor_id']) && $_POST['vendor_id']!=='' && isset($_POST['use_loyality_point']) && $_POST['use_loyality_point']!=='')
	//             {
    //                 $countMobile = $this->model->countData('user',['mobile'=>$_POST['mobile'],'is_suspended'=>0]);
    //                 if($countMobile <= 0){
    //                     if(isset($_POST['fullname']) && $_POST['fullname']!=='')
	//                     {
    //                         $array = array(
    //                             'fullname' => ucfirst($_POST['fullname']),
    //                             'mobile' =>  $_POST['mobile'],
    //                         );
    //                         $this->model->add('user',$array);
    //                         $user_id = $this->db->insert_id();
    //                     }else{
    //                         echo json_encode(['return'=>false,'msg'=>'`fullname` is required as the entered mobile number is new']);
    //                         exit();
    //                     }
    //                     //create user
                        
                        
    //                 }else{
    //                     $userData = $this->model->getRowData('user',['mobile'=>$_POST['mobile'],'is_suspended'=>0]);
    //                     $user_id = $userData['id'];
    //                 }
    //                     // add subscription
    //                     if($this->model->countData('subscription',[]) > 0){
    //                         $number = $this->model->getRowData('subscription',[],null,'id','DESC')['id'] + 1;
    //                         $number = sprintf('%03d',$number);
    //                         $order_id = 'CO'.$number;
    //                     }else{
    //                         $order_id = 'CO'.sprintf('%03d',1);
    //                     }
    //                     $planData = $this->model->getRowData('subscription_plans',['id'=>$_POST['plan_id']]);
    //                     $subscription_expired_on = date('Y-m-d', strtotime('+'.$planData['duration'].''));

    //                     $array = array(
    //                         'order_id' => $order_id,
    //                         'user_id' => $user_id,
    //                         'plan_id' =>  $_POST['plan_id'],
    //                         'vendor_id' =>  $_POST['vendor_id'],
    //                         'expiry_date' =>  $subscription_expired_on,
    //                         'comments' => 'Subscribed from mobile app',
    //                     );
    //                     $this->model->add('subscription',$array);
    //                     $insert_order_id = $this->db->insert_id();

    //                     $amount = $planData['amount'];
    //                     //Loyality point
    //                     if(isset($_POST['use_loyality_point']) && $_POST['use_loyality_point'] == 'Yes'){
    //                         if(isset($_POST['loyality_point']) && $_POST['loyality_point'] !== ''){
    //                             $available_loyality_points = $this->model->getRowData('user',['id'=>$user_id])['reward_point'];
    //                             if($_POST['loyality_point'] > $available_loyality_points){
    //                                 echo json_encode(['return'=>false,'msg'=>'The entered loyality point value is greater than '.$available_loyality_points.'. Please enter the correct amount']); 
    //                                 exit();
    //                             }else{
    //                                 $amount = $planData['amount'] - $_POST['loyality_point'];
    //                                 //add reward point of user
    //                                 $this->db->set('reward_point', 'reward_point-'.$_POST['loyality_point'].'', FALSE);
    //                                 $this->db->where('id', $user_id);
    //                                 $this->db->update('user');
    //                             }
                                
    //                         }else{
    //                             echo json_encode(['return'=>false,'msg'=>'`loyality_point` is required']); 
    //                             exit();
    //                         }
    //                     }
    //                     //add payment
    //                     $array = array(
    //                         'order_id' => $insert_order_id,
    //                         'amount' => $amount,
    //                         'payment_mode' =>  'Online',
    //                     );
    //                     if($this->model->add('payment',$array)){
    //                         echo json_encode(['return'=>true,'logged'=>'yes','msg'=>'Subscribed successfully']); 
                            
    //                     }
    //             }
    //             else
    //             {
    //                 echo json_encode(['return'=>false,'msg'=>'`mobile`,`plan_id`,`vendor_id`,`use_loyality_point(Yes or No)` is required']);
    //             }
    //         }
    // 	    else
    // 		{
    //             echo json_encode(['return'=>false,'msg'=>'Invalid Api key']);
    // 		}
	//     }
	//     else
	// 	{
    //         echo json_encode(['return'=>false,'msg'=>'`api_key` is required']);
	// 	}
                
    // }
    public function addVendorSubscription()
    {
        if(isset($_POST['api_key']) && $_POST['api_key']!=='')
	    {
    	    if($_POST['api_key'] == get_setting()['api_key'])
    	    {
                if(isset($_POST['user_id']) && $_POST['user_id']!=='' && isset($_POST['plan_id']) && $_POST['plan_id']!=='' && isset($_POST['vendor_id']) && $_POST['vendor_id']!=='' && isset($_POST['use_loyality_point']) && $_POST['use_loyality_point']!=='')
	            {
                    $user_id = $_POST['user_id'];
                    if(checkSubscriptionExpirationByVendorPlan($user_id,$_POST['vendor_id'],$_POST['plan_id']) == 'active'){
                        echo json_encode(['return'=>false,'msg'=>'You are already subscribed for this plan']);
                    }else{
                        // add subscription
                        if($this->model->countData('subscription',[]) > 0){
                            $number = $this->model->getRowData('subscription',[],null,'id','DESC')['id'] + 1;
                            $number = sprintf('%03d',$number);
                            $order_id = 'CO'.$number;
                        }else{
                            $order_id = 'CO'.sprintf('%03d',1);
                        }
                        $planData = $this->model->getRowData('subscription_plans',['id'=>$_POST['plan_id']]);
                        $subscription_expired_on = date('Y-m-d', strtotime('+'.$planData['duration'].''));

                        

                        $amount = $planData['amount'];
                        //Loyality point
                        if(isset($_POST['use_loyality_point']) && $_POST['use_loyality_point'] == 'Yes'){
                            if(isset($_POST['loyality_point']) && $_POST['loyality_point'] !== ''){
                                $available_loyality_points = $this->model->getRowData('user',['id'=>$user_id])['reward_point'];
                                if($_POST['loyality_point'] > $available_loyality_points){
                                    echo json_encode(['return'=>false,'msg'=>'The entered loyality point value is greater than '.$available_loyality_points.'. Please enter the correct amount']); 
                                    exit();
                                }else{
                                    $amount = $planData['amount'] - $_POST['loyality_point'];
                                    //add reward point of user
                                    $this->db->set('reward_point', 'reward_point-'.$_POST['loyality_point'].'', FALSE);
                                    $this->db->where('id', $user_id);
                                    $this->db->update('user');
                                }
                                
                            }else{
                                echo json_encode(['return'=>false,'msg'=>'`loyality_point` is required']); 
                                exit();
                            }
                        }
                        //add subscription
                        $array = array(
                            'order_id' => $order_id,
                            'user_id' => $user_id,
                            'plan_id' =>  $_POST['plan_id'],
                            'vendor_id' =>  $_POST['vendor_id'],
                            'expiry_date' =>  $subscription_expired_on,
                            'comments' => 'Subscribed from mobile app',
                        );
                        $this->model->add('subscription',$array);
                        $insert_order_id = $this->db->insert_id();

                        //add payment
                        $array = array(
                            'order_id' => $insert_order_id,
                            'amount' => $amount,
                            'payment_mode' =>  'Online',
                        );
                        if($this->model->add('payment',$array)){
                            echo json_encode(['return'=>true,'logged'=>'yes','msg'=>'Subscribed successfully']); 
                            
                        }
                    }
                        
                }
                else
                {
                    echo json_encode(['return'=>false,'msg'=>'`mobile`,`plan_id`,`vendor_id`,`use_loyality_point(Yes or No)` is required']);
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
