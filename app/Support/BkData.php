<?php

namespace App\Support;

/**
 * Canonical mock data for the booking / appointment template — mirrors
 * booking/react src/data/{mock,types,query}.ts.
 *
 * Raw values (service names, prices, professional/client names) live here; human
 * labels render via the JS i18n bundle (categories, specialties, statuses,
 * weekday names). The resolved arrays are serialized into the page (window.BK)
 * so the Alpine stores (bk-data: services/professionals/appointments/clients)
 * read the same source.
 */
class BkData
{
    // Curated Unsplash sets — beauty/spa/salon theme (IDs verificados).
    private const IMG = [
        'beauty' => ['1521590832167-7bcbfaa6381f','1562322140-8baeececf3df','1503951914875-452162b0f3f1','1604654894610-df63bc536371','1522337360788-8b13dee7a37e','1596755389378-c31d21fd1273','1470259078422-826894b933aa','1600948836101-f9ffda59d250','1516975080664-ed2fc6a32937','1571290274554-6a2eaa771e5f','1522338242992-e1a54906a8da','1633681926022-84c23e8cb2d6'],
        'people' => ['1500648767791-00dcc994a43e','1494790108377-be9c29b29330','1507003211169-0a1dd7228f2d','1438761681033-6461ffad8d80','1633332755192-727a05c4013d','1573496359142-b8d87734a5a2'],
        'city'   => ['1477959858617-67f85cf4f1df','1496568816309-51d7c20e3b21','1480714378408-67cf0d13bc1b'],
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        for ($i = 0; $i < strlen($s); $i++) {
            $h = (($h * 31 + ord($s[$i])) & 0xFFFFFFFF);
        }
        return $h < 0 ? $h + 0x100000000 : $h;
    }

    private static function imgCategory(string $seed): string
    {
        $s = strtolower($seed);
        if (preg_match('/agent|client|user|person|team|member|author|testi|review|avatar|profile|staff|pro-|cli-/', $s)) return 'people';
        if (preg_match('/hero|city|skyline|neighbor|hood|bairro|location|map/', $s)) return 'city';
        return 'beauty';
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    /** Deterministic Unsplash URL — beauty/spa/salon theme. */
    public static function serviceImage(string $seed, int $w = 800, int $h = 600): string
    {
        $cat = self::imgCategory($seed);
        $ids = self::IMG[$cat];
        return self::unsplash($ids[self::imgHash('svc-' . $seed) % count($ids)], $w, $h);
    }

    private static function av(string $seed): string
    {
        $ids = self::IMG['people'];
        return self::unsplash($ids[self::imgHash($seed) % count($ids)], 120, 120);
    }

    // Standard weekly work windows (0=Sun..6=Sat); [startHour, endHour] or null when off.
    private const FULL = [0 => null, 1 => [9, 18], 2 => [9, 18], 3 => [9, 18], 4 => [9, 19], 5 => [9, 19], 6 => [9, 14]];
    private const MORNINGS = [0 => null, 1 => [8, 13], 2 => [8, 13], 3 => [8, 13], 4 => [8, 13], 5 => [8, 13], 6 => [8, 12]];
    private const AFTERNOONS = [0 => null, 1 => [13, 20], 2 => [13, 20], 3 => [13, 20], 4 => [13, 20], 5 => [13, 20], 6 => null];

    /** @return list<array<string,mixed>> */
    public static function services(): array
    {
        return [
            ['id' => 1, 'slug' => 'corte-feminino', 'name' => 'Corte feminino', 'category' => 'cabelo', 'duration' => 60, 'price' => 120, 'description' => 'Corte personalizado com lavagem, finalização e dicas de manutenção.', 'photo' => self::serviceImage('corte-fem'), 'active' => true, 'professionalIds' => [1, 3]],
            ['id' => 2, 'slug' => 'corte-masculino', 'name' => 'Corte masculino', 'category' => 'cabelo', 'duration' => 30, 'price' => 60, 'description' => 'Corte na tesoura ou máquina com acabamento e finalização.', 'photo' => self::serviceImage('corte-masc'), 'active' => true, 'professionalIds' => [2, 1]],
            ['id' => 3, 'slug' => 'coloracao', 'name' => 'Coloração completa', 'category' => 'cabelo', 'duration' => 120, 'price' => 280, 'description' => 'Coloração profissional com produtos premium e tratamento pós-cor.', 'photo' => self::serviceImage('coloracao'), 'active' => true, 'professionalIds' => [3]],
            ['id' => 4, 'slug' => 'barba', 'name' => 'Barba terapia', 'category' => 'barba', 'duration' => 30, 'price' => 50, 'description' => 'Modelagem de barba com toalha quente, óleos e finalização.', 'photo' => self::serviceImage('barba'), 'active' => true, 'professionalIds' => [2]],
            ['id' => 5, 'slug' => 'limpeza-pele', 'name' => 'Limpeza de pele', 'category' => 'estetica', 'duration' => 75, 'price' => 180, 'description' => 'Limpeza profunda com esfoliação, extração e máscara calmante.', 'photo' => self::serviceImage('limpeza'), 'active' => true, 'professionalIds' => [4, 5]],
            ['id' => 6, 'slug' => 'design-sobrancelha', 'name' => 'Design de sobrancelha', 'category' => 'estetica', 'duration' => 30, 'price' => 70, 'description' => 'Design com mapeamento facial, henna opcional e finalização.', 'photo' => self::serviceImage('sobrancelha'), 'active' => true, 'professionalIds' => [4]],
            ['id' => 7, 'slug' => 'manicure', 'name' => 'Manicure & esmaltação', 'category' => 'unhas', 'duration' => 45, 'price' => 65, 'description' => 'Cuidado completo das unhas com esmaltação tradicional ou em gel.', 'photo' => self::serviceImage('manicure'), 'active' => true, 'professionalIds' => [5]],
            ['id' => 8, 'slug' => 'pedicure', 'name' => 'Pedicure spa', 'category' => 'unhas', 'duration' => 60, 'price' => 85, 'description' => 'Pedicure relaxante com escalda-pés, esfoliação e hidratação.', 'photo' => self::serviceImage('pedicure'), 'active' => true, 'professionalIds' => [5]],
            ['id' => 9, 'slug' => 'massagem-relaxante', 'name' => 'Massagem relaxante', 'category' => 'massagem', 'duration' => 60, 'price' => 200, 'description' => 'Massagem corporal com óleos essenciais para alívio de tensões.', 'photo' => self::serviceImage('massagem'), 'active' => true, 'professionalIds' => [6]],
            ['id' => 10, 'slug' => 'avaliacao-nutricional', 'name' => 'Avaliação nutricional', 'category' => 'saude', 'duration' => 50, 'price' => 220, 'description' => 'Consulta com avaliação corporal e plano alimentar personalizado.', 'photo' => self::serviceImage('nutri'), 'active' => false, 'professionalIds' => [6]],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function professionals(): array
    {
        return [
            ['id' => 1, 'slug' => 'ana-paula', 'name' => 'Ana Paula Ferraz', 'avatar' => self::av('pro-ana'), 'specialty' => 'hairstylist', 'bio' => 'Cabeleireira com 12 anos de experiência em cortes e penteados.', 'rating' => 4.9, 'serviceIds' => [1, 2], 'schedule' => self::FULL, 'active' => true],
            ['id' => 2, 'slug' => 'bruno-cardoso', 'name' => 'Bruno Cardoso', 'avatar' => self::av('pro-bruno'), 'specialty' => 'barber', 'bio' => 'Barbeiro especialista em cortes masculinos e barboterapia.', 'rating' => 4.8, 'serviceIds' => [2, 4], 'schedule' => self::AFTERNOONS, 'active' => true],
            ['id' => 3, 'slug' => 'carla-nunes', 'name' => 'Carla Nunes', 'avatar' => self::av('pro-carla'), 'specialty' => 'colorist', 'bio' => 'Colorista certificada, referência em coloração e mechas.', 'rating' => 5.0, 'serviceIds' => [1, 3], 'schedule' => self::FULL, 'active' => true],
            ['id' => 4, 'slug' => 'daniela-souza', 'name' => 'Daniela Souza', 'avatar' => self::av('pro-dani'), 'specialty' => 'esthetician', 'bio' => 'Esteticista focada em saúde da pele e design facial.', 'rating' => 4.7, 'serviceIds' => [5, 6], 'schedule' => self::MORNINGS, 'active' => true],
            ['id' => 5, 'slug' => 'elaine-martins', 'name' => 'Elaine Martins', 'avatar' => self::av('pro-elaine'), 'specialty' => 'manicurist', 'bio' => 'Manicure e pedicure com técnicas de spa e nail art.', 'rating' => 4.9, 'serviceIds' => [5, 7, 8], 'schedule' => self::FULL, 'active' => true],
            ['id' => 6, 'slug' => 'felipe-rocha', 'name' => 'Felipe Rocha', 'avatar' => self::av('pro-felipe'), 'specialty' => 'therapist', 'bio' => 'Massoterapeuta e nutricionista, atendimento integrado de bem-estar.', 'rating' => 4.8, 'serviceIds' => [9, 10], 'schedule' => self::AFTERNOONS, 'active' => true],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function clients(): array
    {
        return [
            ['id' => 1, 'name' => 'Juliana Reis', 'email' => 'juliana@email.com', 'phone' => '+55 11 98700-2001', 'avatar' => self::av('cli-ju'), 'since' => '2025-09-12', 'notes' => 'Prefere atendimento pela manhã.'],
            ['id' => 2, 'name' => 'Marcos Andrade', 'email' => 'marcos@email.com', 'phone' => '+55 11 98700-2002', 'avatar' => self::av('cli-marcos'), 'since' => '2025-11-03', 'notes' => ''],
            ['id' => 3, 'name' => 'Patrícia Lima', 'email' => 'patricia@email.com', 'phone' => '+55 11 98700-2003', 'avatar' => self::av('cli-paty'), 'since' => '2026-01-20', 'notes' => 'Alergia a esmaltes com formol.'],
            ['id' => 4, 'name' => 'Ricardo Gomes', 'email' => 'ricardo@email.com', 'phone' => '+55 11 98700-2004', 'avatar' => self::av('cli-ricardo'), 'since' => '2026-02-14', 'notes' => ''],
            ['id' => 5, 'name' => 'Sofia Albuquerque', 'email' => 'sofia@email.com', 'phone' => '+55 11 98700-2005', 'avatar' => self::av('cli-sofia'), 'since' => '2026-03-08', 'notes' => 'Cliente fidelidade — desconto de 10%.'],
            ['id' => 6, 'name' => 'Thiago Barros', 'email' => 'thiago@email.com', 'phone' => '+55 11 98700-2006', 'avatar' => self::av('cli-thiago'), 'since' => '2026-04-01', 'notes' => ''],
            ['id' => 7, 'name' => 'Vanessa Pires', 'email' => 'vanessa@email.com', 'phone' => '+55 11 98700-2007', 'avatar' => self::av('cli-vanessa'), 'since' => '2026-04-22', 'notes' => ''],
        ];
    }

    /** ISO datetime relative to "today" so the dashboard/agenda always look live. */
    private static function isoAt(int $dayOffset, int $hour, int $minute = 0): string
    {
        $d = new \DateTime('today');
        $d->modify("{$dayOffset} day");
        $d->setTime($hour, $minute, 0);

        return $d->format('Y-m-d\TH:i:s.000\Z');
    }

    /** @return list<array<string,mixed>> */
    public static function appointments(): array
    {
        $services = [];
        foreach (self::services() as $s) {
            $services[$s['id']] = $s;
        }

        $seed = 0;
        $appt = function (int $dayOffset, int $hour, int $minute, int $serviceId, int $professionalId, int $clientId, string $status) use (&$seed, $services): array {
            $s = $services[$serviceId];

            return [
                'id' => 100 + $seed++,
                'serviceId' => $serviceId,
                'professionalId' => $professionalId,
                'clientId' => $clientId,
                'datetime' => self::isoAt($dayOffset, $hour, $minute),
                'duration' => $s['duration'],
                'price' => $s['price'],
                'status' => $status,
                'notes' => '',
            ];
        };

        return [
            // Today
            $appt(0, 9, 0, 1, 1, 1, 'confirmado'),
            $appt(0, 10, 30, 2, 2, 2, 'confirmado'),
            $appt(0, 11, 0, 7, 5, 3, 'pendente'),
            $appt(0, 14, 0, 5, 4, 5, 'confirmado'),
            $appt(0, 16, 0, 9, 6, 6, 'pendente'),
            // Tomorrow
            $appt(1, 9, 30, 3, 3, 5, 'confirmado'),
            $appt(1, 13, 0, 4, 2, 4, 'pendente'),
            $appt(1, 15, 0, 6, 4, 7, 'confirmado'),
            // Later this week
            $appt(2, 10, 0, 8, 5, 1, 'pendente'),
            $appt(3, 11, 0, 1, 1, 3, 'confirmado'),
            $appt(4, 14, 30, 9, 6, 2, 'confirmado'),
            // Past (completed / cancelled) for history
            $appt(-1, 10, 0, 2, 2, 4, 'concluido'),
            $appt(-2, 15, 0, 1, 3, 5, 'concluido'),
            $appt(-3, 11, 0, 7, 5, 1, 'concluido'),
            $appt(-5, 9, 0, 5, 4, 3, 'cancelado'),
            $appt(-7, 16, 0, 9, 6, 6, 'concluido'),
        ];
    }

    /** Revenue series for the dashboard area chart (mirror booking/react REVENUE_SERIES). @return array<string,mixed> */
    public static function revenueSeries(): array
    {
        return [
            'categories' => ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'],
            'appointments' => [8, 11, 9, 14, 16, 12, 4],
            'revenue' => [980, 1340, 1120, 1860, 2120, 1540, 460],
        ];
    }

    // ── Lookups & derived metrics (mirror booking/react src/data/query.ts) ──

    /** @return list<string> */
    public static function categories(): array
    {
        return ['cabelo', 'barba', 'estetica', 'unhas', 'massagem', 'saude'];
    }

    public static function serviceBySlug(string $slug): ?array
    {
        foreach (self::services() as $s) {
            if ($s['slug'] === $slug) {
                return $s;
            }
        }

        return null;
    }

    public static function serviceById(?int $id): ?array
    {
        if ($id === null) {
            return null;
        }
        foreach (self::services() as $s) {
            if ($s['id'] === $id) {
                return $s;
            }
        }

        return null;
    }

    public static function professionalById(?int $id): ?array
    {
        if ($id === null) {
            return null;
        }
        foreach (self::professionals() as $p) {
            if ($p['id'] === $id) {
                return $p;
            }
        }

        return null;
    }

    /** Featured/active services for the home page. @return list<array<string,mixed>> */
    public static function featuredServices(int $limit = 6): array
    {
        $list = array_filter(self::services(), fn ($s) => $s['active']);

        return array_slice(array_values($list), 0, $limit);
    }

    /** Active professionals. @return list<array<string,mixed>> */
    public static function activeProfessionals(): array
    {
        return array_values(array_filter(self::professionals(), fn ($p) => $p['active']));
    }

    private static function ymd(string $iso): string
    {
        return substr($iso, 0, 10);
    }

    /** Dashboard KPI metrics (mirror booking/react computeMetrics). @return array<string,int> */
    public static function metrics(): array
    {
        $appointments = self::appointments();
        $professionals = self::professionals();

        $todayKey = (new \DateTime('today'))->format('Y-m-d');

        $weekStart = new \DateTime('today');
        $dow = (int) $weekStart->format('w'); // 0=Sun
        $diff = ($dow + 6) % 7; // Monday first
        $weekStart->modify("-{$diff} day");
        $weekEnd = (clone $weekStart)->modify('+7 day');

        $today = count(array_filter(
            $appointments,
            fn ($a) => self::ymd($a['datetime']) === $todayKey && $a['status'] !== 'cancelado'
        ));

        $inWeek = array_filter($appointments, function ($a) use ($weekStart, $weekEnd) {
            $t = strtotime($a['datetime']);

            return $t >= $weekStart->getTimestamp() && $t < $weekEnd->getTimestamp() && $a['status'] !== 'cancelado';
        });

        $revenue = array_sum(array_map(
            fn ($a) => $a['price'],
            array_filter($inWeek, fn ($a) => $a['status'] === 'confirmado' || $a['status'] === 'concluido')
        ));

        $weekday = (int) (new \DateTime('today'))->format('w');
        $totalMinutes = 0;
        foreach ($professionals as $p) {
            if (! $p['active']) {
                continue;
            }
            $w = $p['schedule'][$weekday] ?? null;
            if ($w) {
                $totalMinutes += ($w[1] - $w[0]) * 60;
            }
        }
        $bookedMinutes = array_sum(array_map(
            fn ($a) => $a['duration'],
            array_filter($appointments, fn ($a) => self::ymd($a['datetime']) === $todayKey && $a['status'] !== 'cancelado')
        ));
        $occupancy = $totalMinutes > 0 ? (int) round(($bookedMinutes / $totalMinutes) * 100) : 0;

        return [
            'today' => $today,
            'week' => count($inWeek),
            'revenue' => (int) $revenue,
            'occupancy' => $occupancy,
        ];
    }

    /** Top requested services (mirror countByService). @return list<array<string,mixed>> */
    public static function topServices(int $limit = 5): array
    {
        $counts = [];
        foreach (self::appointments() as $a) {
            if ($a['status'] === 'cancelado') {
                continue;
            }
            $counts[$a['serviceId']] = ($counts[$a['serviceId']] ?? 0) + 1;
        }
        arsort($counts);
        $out = [];
        foreach ($counts as $id => $count) {
            $svc = self::serviceById($id);
            if ($svc) {
                $out[] = ['service' => $svc, 'count' => $count];
            }
            if (count($out) >= $limit) {
                break;
            }
        }

        return $out;
    }

    /** Upcoming (future, non-cancelled) appointments sorted by datetime. @return list<array<string,mixed>> */
    public static function upcomingAppointments(int $limit = 5): array
    {
        $now = time();
        $list = array_filter(
            self::appointments(),
            fn ($a) => strtotime($a['datetime']) >= $now && $a['status'] !== 'cancelado'
        );
        usort($list, fn ($a, $b) => strtotime($a['datetime']) <=> strtotime($b['datetime']));

        return array_slice(array_values($list), 0, $limit);
    }
}
