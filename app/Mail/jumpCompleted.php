<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class jumpCompleted extends Mailable
{
    use Queueable, SerializesModels;

    
    //protected $customer;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    // public function __construct(Customer $customer) //
    // {
    //     $this->customer = $customer;
    // }


    public function __construct($details)
    {
        $this->details = $details;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->->from('dzmgmt@skydivegc.com')
        ->subject('Mail from dz mgmt')
        ->view('emails.completedJump');
        //->text('emails.completedJump_plain');

    }
}
