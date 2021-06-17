<?php

namespace App\Mail;

use App\Customer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class jumpCompleted extends Mailable
{
    use Queueable, SerializesModels;

     /**
     * The customer instance.
     *
     * @var Customer
     */
    protected $customer;



    /**
     * Create a new message instance.
     *
     * @param  \App\Customer $customer
     * @return void
     */
    public function __construct() //Customer $customer
    {
        //$this->customer = $customer;
    }



    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('dzmgmt@webmagictulum.com')
                    ->markdown('emails.completedJump');
                    //->text('emails.completedJump_plain')
                    //->with(['jumper' => $this->customer->fullName]);
    }


}
