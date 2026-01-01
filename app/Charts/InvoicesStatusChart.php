<?php

namespace App\Charts;
use App\Models\invoices;
use ArielMejiaDev\LarapexCharts\LarapexChart;
class InvoicesStatusChart
{
    protected LarapexChart $chart;

    public function __construct(LarapexChart $chart)
    {
        $this->chart = $chart;
    }

    public function build()
    {
        $unpaid=round(invoices::where('Value_Status', 2)->count()/invoices::count()*100);
        $paid=round(invoices::where('Value_Status', 1)->count()/invoices::count()*100);
        $partial=round(invoices::where('Value_Status', 3)->count()/invoices::count()*100);
        return $this->chart->pieChart()
            // ->setTitle('Top 3 scorers of the team.')
            ->addData([$unpaid, $paid, $partial])
            ->setLabels(['الفواتير الغير مدفوعة','الفواتير المدفوعة', 'الفواتير المدفوعة جزئيا']);
    }
}
