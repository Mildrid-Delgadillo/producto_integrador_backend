<?php
namespace App\Controllers;
use App\Models\ImageModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;
use Dompdf\Options;

class ImageController extends BaseController
{
    // 1. Función para mostrar la galería (Método 'index')
    public function index()
    {
        if (!session()->get('user_id')) return redirect()->to('/');

        $model = new ImageModel();
        $data = [
            'title' => 'Mi Galería de Imágenes',
            'images' => $model->getByUser(session()->get('user_id'))
        ];

        echo view('header');
        echo view('images/gallery', $data);
        echo view('footer');
    }

    // 2. Función para subir nuevas imágenes
    public function upload()
    {
        if (!session()->get('user_id')) return redirect()->to('/');

        $validationRule = [
            'image' => [
                'label' => 'Image File',
                'rules' => 'uploaded[image]'
                    . '|is_image[image]'
                    . '|mime_in[image,image/jpg,image/jpeg,image/gif,image/png]'
                    . '|max_size[image,2048]', // Máx 2MB
            ],
        ];

        if (! $this->validate($validationRule)) {
            return redirect()->back()->with('error', $this->validator->getErrors());
        }

        $file = $this->request->getFile('image');

        if ($file->isValid() && ! $file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads', $newName);

            $model = new ImageModel();
            $model->save([
                'user_id' => session()->get('user_id'),
                'file_name' => $newName,
                'file_type' => $file->getClientMimeType()
            ]);

            return redirect()->to('/gallery')->with('success', 'Imagen subida exitosamente.');
        }

        return redirect()->back()->with('error', 'Hubo un error al subir la imagen.');
    }

    // 3. Función para eliminar imágenes
    public function delete($id)
    {
        if (!session()->get('user_id')) return redirect()->to('/');

        $model = new ImageModel();
        $image = $model->find($id);

        if ($image && $image['user_id'] == session()->get('user_id')) {
            $filePath = ROOTPATH . 'public/uploads/' . $image['file_name'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            $model->delete($id);
            return redirect()->to('/gallery')->with('success', 'Imagen eliminada.');
        }

        return redirect()->to('/gallery')->with('error', 'No tienes permiso o la imagen no existe.');
    }

    // 4. Exportar Inventario a Excel
    public function exportExcel()
    {
        if (!session()->get('user_id')) return redirect()->to('/');

        $model = new ImageModel();
        $images = $model->getByUser(session()->get('user_id'));

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Nombre de Archivo');
        $sheet->setCellValue('C1', 'Tipo');
        $sheet->setCellValue('D1', 'Fecha de Subida');

        $row = 2;
        foreach ($images as $img) {
            $sheet->setCellValue('A' . $row, $img['id']);
            $sheet->setCellValue('B' . $row, $img['file_name']);
            $sheet->setCellValue('C' . $row, $img['file_type']);
            $sheet->setCellValue('D' . $row, $img['created_at']);
            $row++;
        }

        foreach (range('A', 'D') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'mi_galeria_' . date('Y-m-d') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    // 5. Exportar Catálogo Visual a PDF
    public function exportPdf()
    {
        if (!session()->get('user_id')) return redirect()->to('/');

        $model = new ImageModel();
        $data['images'] = $model->getByUser(session()->get('user_id'));
        $data['user_name'] = session()->get('user_name');

        $html = view('images/pdf_gallery', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream("catalogo_imagenes.pdf", ["Attachment" => true]);
    }
}
