<?php 

namespace App\Library;

use DB;
use Auth;
use Illuminate\Contracts\Auth\Authenticatable;

class PorfolioUser implements Authenticatable 
{
	protected $attributes;

  //
  // Create a new generic User object.
  //
	public function __construct(array $attributes)
	{
		$this->attributes = $attributes;
		
		// Default account id.
		$accts_ids = [];
		$account = [];
		$accounts = [];
		$account_id = 0;
		
		// Get a list of accounts this user has access too.
		$accts = DB::table('AcctUsersLu')
		          ->join('Accounts', 'AcctUsersLuAcctId', '=', 'AccountsId')
		          ->where('AcctUsersLuUserId', $this->attributes[$this->getAuthIdentifierName()])
		          ->get();
		
		foreach($accts AS $key => $row)
		{
  		$accounts[] = [
        'AccountsId' => $row->AccountsId,
        'AccountsOwnerId' => $row->AccountsOwnerId,
        'AccountsDisplayName' => $row->AccountsDisplayName,
        'AcctUsersLuReviewer' => $row->AcctUsersLuReviewer,
        'AcctUsersLuMentor' => $row->AcctUsersLuMentor,
        'AcctUsersLuCandidate' => $row->AcctUsersLuCandidate,
        'AcctUsersLuAdmin' => $row->AcctUsersLuAdmin
  		];
  		
  		$accts_ids[] = $row->AcctUsersLuAcctId;
		}
		
		// Did we pass in the account id we want to work with in the request?
		if(request()->input('account_id') && in_array(request()->input('account_id'), $accts_ids))
		{
  		$account_id = request()->input('account_id');
		}
		
		// Just set a default of the first account we find.
		if(($account_id == 0) && (count($accounts) > 0))
		{
      $account_id = $accounts[0]['AccountsId'];  
		}
		
		// Get the account object for this user.
		foreach($accounts AS $key => $row)
		{
  		if($account_id == $row['AccountsId'])
  		{
    		$account = $row;
  		}
		}
				
		// Add in account information. (Every request must only be about one account).
		$this->attributes['AccountsId'] = $account_id;
		
		// Add in the user perms.
		$this->attributes['AcctUsersLuReviewer'] = $account['AcctUsersLuReviewer'];
		$this->attributes['AcctUsersLuMentor'] = $account['AcctUsersLuMentor'];
		$this->attributes['AcctUsersLuCandidate'] = $account['AcctUsersLuCandidate'];
		$this->attributes['AcctUsersLuAdmin'] = $account['AcctUsersLuAdmin'];
		
		// Add all the accounts to the object.
		$this->attributes['Accounts'] = $accounts;			
	}

  //
  // Get the unique identifier for the user.
  //
	public function getAuthIdentifier()
	{
		return $this->attributes[$this->getAuthIdentifierName()];
	}

  //
  // Get the password for the user.
  //
	public function getAuthPassword()
	{
		return $this->attributes['password'];
	}

  //
  // Get the "remember me" token value.
  //
	public function getRememberToken()
	{
    return $this->attributes[$this->getRememberTokenName()];
	}

  //
  // Set the "remember me" token value.
  //
	public function setRememberToken($value)
	{
		$this->attributes[$this->getRememberTokenName()] = $value;
	}

  //
  // Get the column name for the "remember me" token.
  //
	public function getRememberTokenName()
	{
		return 'UsersRememberMe';
	}

  //
  // Return getAuthIdentifierName.
  //
  public function getAuthIdentifierName()
  {
    return 'UsersId';
  }

  //
  // Dynamically access the user's attributes.
  //
	public function __get($key)
	{
		return $this->attributes[$key];
	}

  //
  // Dynamically set an attribute on the user.
  //
	public function __set($key, $value)
	{
		$this->attributes[$key] = $value;
	}

  //
  // Dynamically check if a value is set on the user.
  //
	public function __isset($key)
	{
		return isset($this->attributes[$key]);
	}

  //
  // Dynamically unset a value on the user.
  //
	public function __unset($key)
	{
		unset($this->attributes[$key]);
	}
}

/* End File */