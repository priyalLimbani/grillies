<?php
namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
class SendForPrint extends Mailable
{
    use Queueable, SerializesModels;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($order_id, $order_summarie_detail, $order_detail, $yourname, $restaurant_mail, $user_mail)
    {
        $this->id=$order_id;
        $this->summariedetail=$order_summarie_detail;
        $this->orderdetail=$order_detail;
        $this->your_name=$yourname;
        $this->restaurant_mail=$restaurant_mail;
        $this->user_mail=$user_mail;
    }
    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $order_id=$this->id;
        $order_summarie_detail=$this->summariedetail;
        $order_detail=$this->orderdetail;
        $yourname=$this->your_name;
        $restaurant_mail=$this->restaurant_mail;
        $user_mail=$this->user_mail;
        $transactiondetail=\App\Transaction::where("order_id",$order_id)->get()->first();
        if(!is_null($transactiondetail)){
          if(!is_null($transactiondetail->card_number)){
            $enc_cardnumber="xxxxxxxxxx".substr($transactiondetail->card_number, -4);
            $enc_cardtype=$transactiondetail->CardType;
          }
          else{
            $enc_cardnumber="";
            $enc_cardtype="";
          }
        }
        else{
          $enc_cardnumber="";
          $enc_cardtype="";
        }
        if($restaurant_mail!=null && $user_mail!=null){
          return $this->from('grillies@grillies.ca')
            ->subject('New Order - Grillies')
            ->cc($user_mail)
            ->bcc($restaurant_mail)
            ->bcc('shubhampokhriyal@hotmail.com')
            ->view('sendmail', compact('order_id', 'order_summarie_detail', 'order_detail', 'yourname','enc_cardnumber','enc_cardtype'));
        }
        elseif($restaurant_mail!=null && $user_mail==null){
          return $this->from('grillies@grillies.ca')
            ->subject('New Order - Grillies')
            ->bcc($restaurant_mail)
            ->bcc('shubhampokhriyal@hotmail.com')
            ->view('sendmail', compact('order_id', 'order_summarie_detail', 'order_detail', 'yourname','enc_cardnumber','enc_cardtype'));
        }
    }
}//main function
