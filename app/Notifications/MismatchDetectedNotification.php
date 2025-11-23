<?php

namespace App\Notifications;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MismatchDetectedNotification extends Notification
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
            ->subject('⚠️ تنبيه: عدم تطابق في الفاتورة ' . $this->invoice->invoice_number)
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('تم اكتشاف عدم تطابق في الفاتورة التالية:')
            ->line('رقم الفاتورة: ' . $this->invoice->invoice_number)
            ->line('المورد: ' . $this->invoice->supplier_name)
            ->line('الفوارق: ' . ($this->invoice->comparison?->discrepancies ?? 'غير محدد'))
            ->action('عرض التفاصيل', route('dashboard.admin.invoices.show', $this->invoice->invoice_number))
            ->line('يرجى مراجعة الفاتورة واتخاذ الإجراء المناسب.');
    }

    public function toArray($notifiable)
    {
        return [
            'invoice_number' => $this->invoice->invoice_number,
            'supplier_name' => $this->invoice->supplier_name,
            'discrepancies' => $this->invoice->comparison?->discrepancies,
            'message' => 'عدم تطابق في الفاتورة: ' . $this->invoice->invoice_number
        ];
    }
}
