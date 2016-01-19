<?php 

namespace App\Library;

use DB;
use Hash;
use App\Library\CloudmanicUser;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Contracts\Auth\Authenticatable as UserContract;

class PorfolioAuth implements UserProvider 
{
  //
  // Get the user by id.
  //
  public function retrieveById($id)
  {
    $user = DB::table('Users')->where('UsersId', $id)->first();
    return $this->getGenericUser($user);
  }

  //
  // Get by Token. Note: We do not use remember_me tokens. We just 
  // have long session tokens. Remember me tokens seem insecure.
  //
  public function retrieveByToken($identifier, $token)
  {
    return false;
  }

  //
  // Update remember Token. Note: We do not use remember_me tokens. We just 
  // have long session tokens. Remember me tokens seem insecure.
  //
  public function updateRememberToken(UserContract $user, $token)
  {    
    return true;
/*
    // Update the database with the new remember token.
    DB::table('Users')
      ->where('UsersId', $user->getAuthIdentifier())
      ->update([ $user->getRememberTokenName() => $token ]);    
    
    // Return happy.
    return true;
*/
  }

  //
  // Log a user in.
  // 
  public function retrieveByCredentials(array $credentials)
  {    
    $user = DB::table('Users')->where('UsersEmail', $credentials['email'])->first();    
    return $this->getGenericUser($user);
  }

  //
  // Validate password.
  //
  public function validateCredentials(UserContract $user, array $credentials)
  {    
    // Old school way of dealing with hashes
    if(md5($credentials['password'] . $user->UsersSalt) == $user->UsersPassword)
    {
      return true;
    } else
    {
      return false;
    }
    
    // Cool Laravel way TODO: move to this method.
    //return Hash::check($credentials['password'], $user->UsersPassword);      
  }
    
  // -------------- Private Helper Functions ----------------- //
  
  //
  // Get the generic user
  //
  private function getGenericUser($user)
  {    
    // Return the user.
    if($user !== null)
    {
      return new CloudmanicUser((array) $user);
    }
    
    // Booooo!!! (must be null)
    return null;
  }    
}

/* End File */