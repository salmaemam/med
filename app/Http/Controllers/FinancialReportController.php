<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use App\FinancialReportsExport;
use App\Models\FinancialReport;
use App\Models\UserSubscription;
use App\Services\InvoiceService;
use App\Traits\ApiResponseTrait;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\FinancialReportExport;
use App\Http\Resources\Api\V1\Dashboard\FinancialReportResource;

class FinancialReportController extends Controller
{
    use ApiResponseTrait;
    public function index()
    {
        return $this->respondWithCollection(FinancialReportResource::collection(FinancialReport::all()));
    }

    public function show($id)
    {
        $report = FinancialReport::findOrFail($id);
        $report->load("user", "transactionable");
        return $this->respondWithCollection(FinancialReportResource::make($report));
    }


    public function Summary()
    {
        $reports = FinancialReport::all();

        $summary = [
            'total_income' => $reports->sum("total_price"),                 // إجمالي الدخل من جميع المستخدمين
            'individual_users_income' => $reports->where("transactionable_type", "UserSubscription")->sum("total_price"),       // دخل المستخدمين الأفراد فقط
            'service_providers_income' => $reports->where("transactionable_type", "Announcement")->sum("total_price"),      // دخل مقدمي الخدمات فقط
            'total_vat_amount' =>  $reports->sum("tax_in_value"),              // إجمالي الضرائب
            'system_net_profit' =>  $reports->sum("system_profit"),             // صافي أرباح النظام
            'total_transactions_count' => $reports->count(),      // عدد العمليات المالية
        ];


        return $this->respondWithSuccess(__("--"), $summary);
    }


    public function invoiceGenerate(
        $id,
        InvoiceService $invoiceService
    ) {
        $reports = FinancialReport::findOrFail($id);

        $url = $invoiceService->generateAndSaveInvoice(
            order: $reports,
            locale: app()->getLocale(),
            view_name: 'invoice',
            user: $reports->user
        );

        return response()->json([
            'status' => true,
            'invoice_url' => $url
        ]);
    }

    public function export()
       {
      /*   $format = $request->get('format', 'excel'); // excel or pdf
        $filters = $request->only(['user_name', 'mobile_number', 'type', 'transactionable_type', 'from', 'to']);
 */
        return Excel::download(new FinancialReportExport(), 'financial_reports.xlsx');

    }
}
