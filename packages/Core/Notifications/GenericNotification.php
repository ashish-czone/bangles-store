<?php

namespace Czone\Core\Notifications;

use Benwilkins\FCM\FcmMessage;
use Czone\Core\Api\Classes\PDFHelper;
use Czone\Core\Api\Utils;
use Czone\Core\Notifications\Models\NotificationTemplate;
use Czone\Sms\SmsMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\NexmoMessage;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class GenericNotification extends Notification
{
    use Queueable;


    protected $channels = [];

    protected $templates = [];
    protected $templateData = [];

    protected $compilationNeeded = false;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(string $notificationName, array $templateData = [], array $channels = null)
    {
        $this->templateData = $templateData;
        $this->channels = $channels?array_keys($channels): [];
        $this->templates = NotificationTemplate::all()
                ->where("title", "=", $notificationName)
                ->keyBy("channel")
                ;
        if($this->templates->count()){
        	$this->channels = $this->templates->keys()->toArray();
            $this->compilationNeeded = true;
        }


    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return $this->channels;
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {

        if(is_callable($this->templates['mail']->body)){
            $this->templates['mail']->body = $this->templates['mail']->body($notifiable, $this->templateData);
        }
        $message = $this->replacePlaceholders($this->templates['mail']->body, $this->templateData);
        $subject    =   $this->replacePlaceholders($this->templates['mail']->subject, $this->templateData);


        $newMessage =  (new MailMessage)
                    ->subject($subject)
                    ->line($message)
            ;

        if($this->templates['mail']->notificationTemplateAttachments){
            foreach ($this->templates['mail']->notificationTemplateAttachments as $attachment){
                $attachmentData = PDFHelper::fromViewToPDF($attachment->view, $this->templateData, $attachment->title, 'S');
                $newMessage->attachData($attachmentData, $attachment->title, [
                    'mime' => $attachment->mime_type,
                ]);
            }

        }
        $mail = $this->templates['mail'];
        $from = $mail->sender_email? $mail->sender_email: config('mail.from.address');
        $fromName = $mail->sender_name? $mail->sender_name: config('mail.from.name');
        $newMessage->from($from, $fromName);
        if($this->templates['mail']->cc){
            $newMessage->cc = explode(',', $this->templates['mail']->cc);
        }
        if($this->templates['mail']->bcc){
            $newMessage->bcc = explode(',', $this->templates['mail']->bcc);
        }

        return $newMessage;
    }


    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return object
     */
    public function toDatabase($notifiable)
    {
        if(is_callable($this->templates['database']->body)){
            $func = $this->templates['database']->body;
            $this->templates['database']->body = $func($notifiable, $this->templateData);
        }
        $message = $this->replacePlaceholders($this->templates['database']->body, $this->templateData);
        return (object)[
            'data' => $message
        ];
    }

    /**
     * Get the Nexmo / SMS representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return NexmoMessage
     */
    public function toNexmo($notifiable)
    {

        $message = $this->replacePlaceholders($this->templates['nexmo']->body, $this->templateData);

        return (new NexmoMessage())
            ->from(config('sms.from'))
            ->content($message);
    }

    public function toSms($notifiable)
    {

        $message = $this->replacePlaceholders($this->templates['sms']->body, $this->templateData);

        return (new SmsMessage())
            ->content($message);
    }

    public function toFcm($notifiable)
    {

        $body = $this->replacePlaceholders($this->templates['fcm']->body, $this->templateData);

        $message = new FcmMessage();
        $message->content([
            'title'        => $this->templates['fcm']->subject,
            'body'         => $body,
            'sound'        => '', // Optional
            'icon'         => '', // Optional
            'click_action' => '' // Optional
        ])->data([
            'param1' => '' // Optional
        ])->priority(FcmMessage::PRIORITY_HIGH); // Optional - Default is 'normal'.

        return $message;
    }

    protected function replacePlaceholders($message, $templateData) {

        if($this->compilationNeeded){
            //Before compiling the database body, we should run a regex to make sure that only {{}} tags gets executed
            $message = viewFromString($message, $templateData);
        }else{
            $message = view($message, $templateData)->render();
        }

        return $message;


    }


    protected function parseString($message, $notifiable, $templateData){
        $message = preg_replace_callback('/{(.*?)}/', function($match) use($notifiable, $templateData){
            if(strstr($match[1], '$user')){
                list($f1, $f2) = explode('->', $match[1]);
                return $notifiable->$f2;
            }else{
                return Utils::replaceDotsWithProperties(str_replace('$'.$templateData->getTable().'->', '', $match[1]), $templateData);
            }


        }, $message);


        return $message;
    }


}