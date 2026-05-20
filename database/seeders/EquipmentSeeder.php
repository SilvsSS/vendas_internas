<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Equipment::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $notebooks = Category::where('slug', 'notebooks')->first();
        $celulares = Category::where('slug', 'celulares')->first();
        $desktops  = Category::where('slug', 'desktops')->first();
        $headsets  = Category::where('slug', 'headsets')->first();
        $tablets   = Category::where('slug', 'tablets')->first();

        $items = [
            [
                'category_id'       => $notebooks?->id,
                'name'              => 'Notebook Dell Latitude 5420',
                'short_description' => 'Notebook corporativo i5 11ª geração, 8 GB RAM, SSD 256 GB — ótimo estado.',
                'description'       => "Notebook Dell Latitude 5420 em excelente estado de conservação. Utilizado por pouco mais de um ano no setor administrativo.\n\nAcompanha carregador original e capa de transporte.",
                'characteristics'   => "Processador: Intel Core i5-1135G7 (11ª geração)\nMemória RAM: 8 GB DDR4\nArmazenamento: SSD 256 GB NVMe\nTela: 14\" Full HD IPS\nSistema: Windows 11 Pro\nConectividade: Wi-Fi 6, Bluetooth 5.1, USB-C, USB 3.0 x2, HDMI",
                'price'             => 1200.00,
                'status'            => 'available',
            ],
            [
                'category_id'       => $notebooks?->id,
                'name'              => 'Notebook Lenovo ThinkPad E14',
                'short_description' => 'ThinkPad E14 Ryzen 5, 16 GB RAM, SSD 512 GB — sem arranhões.',
                'description'       => "Lenovo ThinkPad E14 em perfeito estado. Utilizado apenas em home office durante 8 meses. Teclado e tela sem defeitos. Acompanha carregador original.",
                'characteristics'   => "Processador: AMD Ryzen 5 5500U\nMemória RAM: 16 GB DDR4\nArmazenamento: SSD 512 GB NVMe\nTela: 14\" Full HD IPS antirreflexo\nSistema: Windows 11 Home\nBateria: autonomia ~8h",
                'price'             => 1650.00,
                'status'            => 'available',
            ],
            [
                'category_id'       => $celulares?->id,
                'name'              => 'iPhone 13 128 GB Meia-Noite',
                'short_description' => 'iPhone 13 128 GB, bateria 89%, sem arranhões visíveis, desbloqueado.',
                'description'       => "iPhone 13 em ótimo estado. Utilizado como aparelho corporativo por 18 meses. Sem arranhões na tela (usou película desde o primeiro dia). Bateria com 89% de saúde.\n\nDesacompanha caixa original. Acompanha cabo USB-C para Lightning.",
                'characteristics'   => "Armazenamento: 128 GB\nCor: Meia-Noite (preto)\nSistema: iOS 17 (atualizado)\nSaúde da bateria: 89%\nCamera: 12 MP dual + 12 MP frontal\nConectividade: 5G, Wi-Fi 6, Bluetooth 5.0",
                'price'             => 2200.00,
                'status'            => 'available',
            ],
            [
                'category_id'       => $celulares?->id,
                'name'              => 'Samsung Galaxy A54 5G 128 GB',
                'short_description' => 'Galaxy A54 5G preto, excelente estado, carregador incluso.',
                'description'       => "Samsung Galaxy A54 5G em excelente estado. Aparelho corporativo usado por 12 meses. Acompanha carregador 25W original e capa protetora.",
                'characteristics'   => "Armazenamento: 128 GB\nRAM: 6 GB\nTela: 6.4\" Super AMOLED 120 Hz\nCamera principal: 50 MP OIS\nBateria: 5.000 mAh\nSistema: Android 14\nConectividade: 5G, Wi-Fi 6",
                'price'             => 980.00,
                'status'            => 'reserved',
            ],
            [
                'category_id'       => $desktops?->id,
                'name'              => 'Desktop HP EliteDesk 800 G6',
                'short_description' => 'Mini PC HP EliteDesk, i5 10ª geração, 16 GB RAM, SSD 256 GB.',
                'description'       => "Mini PC HP EliteDesk 800 G6 em excelente estado. Pequeno, silencioso e potente para uso corporativo. Saindo por renovação do parque de máquinas.\n\nNão acompanha monitor, teclado ou mouse.",
                'characteristics'   => "Processador: Intel Core i5-10500T\nMemória RAM: 16 GB DDR4\nArmazenamento: SSD 256 GB NVMe\nSaídas de vídeo: DisplayPort, HDMI\nConectividade: Wi-Fi, Bluetooth, USB 3.1 x4, USB-C\nFator de forma: Mini PC",
                'price'             => 1400.00,
                'status'            => 'available',
            ],
            [
                'category_id'       => $desktops?->id,
                'name'              => 'Desktop Dell OptiPlex 7080',
                'short_description' => 'OptiPlex 7080 SFF, i7 10ª geração, 16 GB RAM, SSD 512 GB.',
                'description'       => "Dell OptiPlex 7080 Small Form Factor em bom estado. Máquina robusta e silenciosa. Excelente para quem precisa de performance no escritório sem ocupar espaço.\n\nNão acompanha monitor, teclado ou mouse.",
                'characteristics'   => "Processador: Intel Core i7-10700\nMemória RAM: 16 GB DDR4\nArmazenamento: SSD 512 GB + HD 1 TB\nGráfico: Intel UHD 630\nSaídas: DisplayPort x2, HDMI, VGA\nSistema: Windows 11 Pro",
                'price'             => 1900.00,
                'status'            => 'available',
            ],
            [
                'category_id'       => $headsets?->id,
                'name'              => 'Headset Jabra Evolve2 55',
                'short_description' => 'Headset sem fio com cancelamento de ruído ativo, Microsoft Teams certificado.',
                'description'       => "Jabra Evolve2 55 em ótimo estado. Headset profissional com ANC (cancelamento de ruído ativo) excelente para reuniões e calls. Certificado para Microsoft Teams.\n\nAcompanha dongle USB e cabo de carregamento.",
                'characteristics'   => "Conectividade: Bluetooth 5.0 + dongle USB\nCancelamento de ruído: ANC (ativo)\nAutonomia: até 36h (sem ANC) / 14h (com ANC)\nMicrofone: 6 microfones com beamforming\nCertificação: Microsoft Teams, UC\nNota de carga: USB-C",
                'price'             => 850.00,
                'status'            => 'available',
            ],
            [
                'category_id'       => $headsets?->id,
                'name'              => 'Headset Logitech H800 Sem Fio',
                'short_description' => 'Headset sem fio leve com microfone, receptor USB, autonomia de 6h.',
                'description'       => "Logitech H800 em bom estado. Headset sem fio leve e confortável para uso no dia a dia. Funciona via dongle USB 2.4 GHz. Inclui estojo de transporte.",
                'characteristics'   => "Conectividade: 2.4 GHz (dongle USB) + Bluetooth\nAutonomia: até 6h\nMicrofone: dobrável com cancelamento de ruído\nCompatibilidade: Windows, Mac, iOS, Android\nControles: volume e mudo no headset",
                'price'             => 280.00,
                'status'            => 'sold',
            ],
            [
                'category_id'       => $tablets?->id,
                'name'              => 'iPad 9ª Geração 64 GB Wi-Fi',
                'short_description' => 'iPad 9ª geração 64 GB Wi-Fi Cinza Espacial, bateria 92%, sem arranhões.',
                'description'       => "iPad de 9ª geração em excelente estado. Utilizado em apresentações e reuniões. Tela sem arranhões, bateria com 92% de saúde.\n\nAcompanha cabo Lightning e carregador USB de 20W.",
                'characteristics'   => "Tela: 10.2\" Retina\nArmazenamento: 64 GB\nConectividade: Wi-Fi (sem 4G/5G)\nChip: Apple A13 Bionic\nSaúde da bateria: 92%\nSistema: iPadOS 17\nCor: Cinza Espacial",
                'price'             => 1350.00,
                'status'            => 'available',
            ],
            [
                'category_id'       => $tablets?->id,
                'name'              => 'Samsung Galaxy Tab S6 Lite',
                'short_description' => 'Tab S6 Lite 64 GB Wi-Fi com S Pen, capa folio inclusa.',
                'description'       => "Samsung Galaxy Tab S6 Lite em bom estado. Vem com a S Pen original e capa folio com suporte. Ideal para anotações, leitura de documentos e reuniões.",
                'characteristics'   => "Tela: 10.4\" TFT LCD\nArmazenamento: 64 GB + microSD\nConectividade: Wi-Fi\nProcessador: Exynos 9611\nS Pen: inclusa\nSistema: Android 13 (One UI 5)\nCor: Cinza Oxford",
                'price'             => 720.00,
                'status'            => 'available',
            ],
        ];

        foreach ($items as $data) {
            $slug = $base = Str::slug($data['name']);
            $count = 1;
            while (Equipment::where('slug', $slug)->exists()) {
                $slug = $base . '-' . $count++;
            }
            $data['slug'] = $slug;
            Equipment::create($data);
        }
    }
}
