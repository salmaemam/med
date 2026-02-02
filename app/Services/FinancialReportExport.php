<?php
namespace App\Services;

use App\Models\FinancialReport;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FinancialReportExport implements FromCollection, WithHeadings
{


    public function collection()
    {
        $query = FinancialReport::query();
/* 
        foreach ($this->filters as $key => $value) {
            if (!empty($value) && method_exists(FinancialReport::class, 'scopeOf' . ucfirst($key))) {
                $query->{'of' . ucfirst($key)}($value);
            }
        } */

        return $query->get([
            'id',
            'user_name',
            'mobile_number',
            'user_type',
            'transactionable_type',
           // 'package_name',
           // 'number_days',
            'original_price',
            'tax_in_value',
            'total_price',
            'system_profit',
            'created_at'
        ]);
    }

    public function headings(): array
    {
        return [
            'م',
            'اسم المستخدم',
            'رقم الجوال',
            'نوع المستخدم',
            'نوع العملية',
        //    'اسم الباقة / الاشتراك',
        //    'عدد الأيام / عدد الحضور',
            'المبلغ الأساسي',
            'قيمة الضريبة',
            'إجمالي المبلغ',
            'صافي أرباح النظام',
            'تاريخ العملية'
        ];
    }
}
