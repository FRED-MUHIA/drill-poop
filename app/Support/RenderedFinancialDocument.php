<?php

namespace App\Support;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Throwable;

class RenderedFinancialDocument
{
    private mixed $pdf = null;

    public function __construct(
        private readonly string $view,
        private readonly array $data,
        private readonly string $basename,
    ) {}

    public function output(): string
    {
        if ($pdf = $this->pdf()) {
            return $pdf->output();
        }

        return view($this->view, $this->data)->render();
    }

    public function download(): Response
    {
        if ($pdf = $this->pdf()) {
            return $pdf->download($this->filename());
        }

        return response($this->output(), 200, [
            'Content-Disposition' => 'inline; filename="'.$this->fallbackFilename().'"',
            'Content-Type' => $this->mime(),
        ]);
    }

    public function filename(): string
    {
        return $this->basename.($this->pdf() ? '.pdf' : '.html');
    }

    public function mime(): string
    {
        return $this->pdf() ? 'application/pdf' : 'text/html';
    }

    private function fallbackFilename(): string
    {
        return $this->basename.'.html';
    }

    private function pdf(): mixed
    {
        if ($this->pdf !== null) {
            return $this->pdf;
        }

        if (! class_exists(Pdf::class)) {
            return false;
        }

        try {
            return $this->pdf = Pdf::loadView($this->view, $this->data)->setPaper('a4');
        } catch (Throwable $exception) {
            report($exception);

            return $this->pdf = false;
        }
    }
}
