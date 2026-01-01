<?php

namespace App\Charts;
use App\Models\invoices;
use ArielMejiaDev\LarapexCharts\LarapexChart;

class InvoicesChart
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
        return $this->chart->barChart()
            // ->setTitle('نسبة الفواتير')
            ->setXAxis([
                'الفواتير الغير مدفوعة','الفواتير المدفوعة','الفواتير المدفوعة جزئيا'
            ])

            ->addData('Invoices%', [$unpaid, $paid, $partial])
            ->setHeight(350);
    }
}
