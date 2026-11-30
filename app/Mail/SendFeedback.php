<?php
namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
class SendFeedback extends Mailable
{
    use Queueable, SerializesModels;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name, $contactno, $email, $msg)
    {
        $this->name=$name;
        $this->contactno=$contactno;
        $this->email=$email;
        $this->msg=$msg;
    }
    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
      $name=$this->name;
      $contactno=$this->contactno;
      $email=$this->email;
      $msg=$this->msg;
      return $this->from('grillies@grillies.ca')
        ->subject('Customer Feedback - Grillies')
        // ->bcc('amit@codepenters.com')
        ->view('feedbackmail', compact('name', 'contactno', 'email', 'msg'));
    }
}
