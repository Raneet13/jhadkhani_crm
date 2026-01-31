<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use App\Models\AdminModel;
use CodeIgniter\CLI\CLI;

class MyCronJob extends BaseCommand
{
    protected $group       = 'MyCommands';
    protected $name        = 'cron:myjob';
    protected $description = 'Runs my custom cron job.';

	public $db, $AdminModel, $session;
	public function __construct()
	{
		$db = db_connect();
		$this->db = db_connect();

		$this->AdminModel = new AdminModel(db_connect());
		$this->session = session();
		helper(['form', 'url', 'validation']);
	}
	
    function orderAmount($user_id)
	{
		$userDatas = $this->db->table('orders')->where('user_id', $user_id)->get()->getResult();
		$total_price = 0;
		foreach ($userDatas as $userData) {
			$tot_price = $userData->price * $userData->qty + $userData->shipping_charge;
			$total_price += $tot_price;
		}
		return $total_price;
	}
	
	function paidAmount($user_id)
	{
		$userTransactionDatas = $this->db->table('transaction')->where('cust_id', $user_id)->get()->getResult();
		$paid_amount = 0;
		foreach ($userTransactionDatas as $userTransactionData) {
			$paid_amount += $userTransactionData->paid_amount;
		}
		return $paid_amount;
	}

    public function run(array $params)
    {
        // Fetch interest rate from settings
    	$setingData = $this->db->table('settingg')->get()->getRow();
    	$interest_rate = $setingData->intrest;
    	$users = $this->db->table('user')->get()->getResult();
    
    	foreach ($users as $user) {
    		$user_id = $user->id;
    		$orderAmount = $this->orderAmount($user_id);
    		$paidAmount = $this->paidAmount($user_id);
    		$restAmount = $orderAmount - $paidAmount;
    		$interest_percentage = $interest_rate / 100;
    		$interest_amount = $restAmount * $interest_percentage;
    
    		$existingInterestRecord = $this->db->table('customer_interest')->where('user_id', $user_id)->get()->getRow();
    
    		if ($existingInterestRecord) {
    			$new_interest_amount = $existingInterestRecord->interest_amount + $interest_amount;
    			$this->db->table('customer_interest')->where('user_id', $user_id)->update([
    				'interest_amount' => $new_interest_amount,
    				'date' => date('Y-m-d H:i:s'),
    			]);
    		} else {
    			$this->db->table('customer_interest')->insert([
    				'user_id' => $user_id,
    				'interest_amount' => $interest_amount,
    				'date' => date('Y-m-d H:i:s'),
    			]);
    		}
    	}
    
    	echo "Credit interest updated successfully.";
    }
}
