<?php

namespace App\Notifications;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvoiceCreatedNotification extends Notification
{
    use Queueable;

    protected $invoice;

    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('فاتورة جديدة - ' . $this->invoice->invoice_number)
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('تم إنشاء فاتورة جديدة في النظام.')
            ->line('رقم الفاتورة: ' . $this->invoice->invoice_number)
            ->line('المورد: ' . $this->invoice->supplier_name)
            ->line('يرجى تسجيل بيانات الوصول عند استلام الشحنة.')
            ->action('عرض الفاتورة', route('dashboard.party2'))
            ->line('شكراً لاستخدامك نظام تتبع الحمولة!');
    }

    public function toArray($notifiable)
    {
        return [
            'invoice_number' => $this->invoice->invoice_number,
            'supplier_name' => $this->invoice->supplier_name,
            'message' => 'فاتورة جديدة: ' . $this->invoice->invoice_number
        ];
    }
}
