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


    protected $customer;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Customer $customer) //
    {
        $this->customer = $customer;
    }



    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        //var_dump($this->customer);

        return $this->from('dzmgmt@skydivegc.com', 'Paragon Skydive')
        ->subject('Skydive Jump Certificate')
        ->view('emails.completedJump')
        ->with([
            'name' => $this->customer->fullName,
            'url' => '/getCertificate/' . $this->customer->id
            //'email' => $this->customer->email
    ]);
        //->text('emails.completedJump_plain');

    }
}
