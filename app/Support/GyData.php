<?php

namespace App\Support;

/**
 * Canonical mock data for the Gym / Fitness template — mirrors
 * gym/react src/data/{mock,query,types}.ts.
 *
 * Raw values (names, numbers, dates) live here; human labels render via the JS
 * i18n bundle (statuses, plan periods, weekdays, modalities…). The resolved
 * arrays are serialized into the page (window.GY) so the Alpine stores
 * (gy-gym: students/plans/classes/instructors/modalities/workouts/checkins/
 * payments + studentFilters) read the same source.
 */
class GyData
{
    /** Curated Unsplash sets por tema (IDs verificados). Fitness: academias/treinos. People: instrutores/alunos. */
    private const IMG = [
        'fitness' => ['1534438327276-14e5300c3a48', '1571019614242-c5c5dee9f50b', '1517836357463-d25dfeac3438', '1583454110551-21f2fa2afe61', '1605296867304-46d5465a13f1', '1526506118085-60ce8714f8c5', '1594737625785-a6cbdabd333c', '1574680096145-d05b474e2155', '1506629082955-511b1aa562c8', '1581009137042-c552e485697a', '1489944440615-453fc2b6a9a9', '1540497077202-7c8a3999166f'],
        'people' => ['1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d', '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2'],
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        $len = strlen($s);
        for ($i = 0; $i < $len; $i++) {
            $h = ($h * 31 + ord($s[$i])) & 0xFFFFFFFF;
        }
        return $h;
    }

    private static function imgCategory(string $seed): string
    {
        $s = strtolower($seed);
        if (preg_match('/instructor|student|person|team|member|author|testi|review|avatar|profile|staff|inst|tutor/', $s)) return 'people';
        return 'fitness';
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    public static function photoUrl(string $slug, int $i, int $w = 160, int $h = 160): string
    {
        $ids = self::IMG[self::imgCategory($slug)] ?? self::IMG['fitness'];
        return self::unsplash($ids[self::imgHash("{$slug}-{$i}") % count($ids)], $w, $h);
    }

    private static function photo(string $seed): string
    {
        return self::photoUrl($seed, 0, 160, 160);
    }

    private static function today(): \DateTime
    {
        return new \DateTime('today');
    }

    private static function iso(\DateTime $d): string
    {
        return $d->format('Y-m-d');
    }

    private static function daysAgo(int $n): string
    {
        $d = self::today();
        $d->modify("-{$n} day");
        return self::iso($d);
    }

    private static function monthsAgo(int $n): string
    {
        // Anchor to the first of the month so subtracting never overflows the day.
        $d = new \DateTime('first day of this month');
        $d->modify("-{$n} month");
        return self::iso($d);
    }

    // ---- Modalities --------------------------------------------------------

    /** @return list<array<string,mixed>> */
    public static function modalities(): array
    {
        return [
            ['id' => 'musculacao', 'color' => '#465fff', 'icon' => 'dumbbell'],
            ['id' => 'crossfit', 'color' => '#f04438', 'icon' => 'flame'],
            ['id' => 'spinning', 'color' => '#f79009', 'icon' => 'heart-pulse'],
            ['id' => 'yoga', 'color' => '#12b76a', 'icon' => 'heart-pulse'],
            ['id' => 'pilates', 'color' => '#0ba5ec', 'icon' => 'target'],
            ['id' => 'funcional', 'color' => '#7592ff', 'icon' => 'activity'],
            ['id' => 'jumpfit', 'color' => '#dc6803', 'icon' => 'flame'],
            ['id' => 'natacao', 'color' => '#0086c9', 'icon' => 'activity'],
            ['id' => 'boxe', 'color' => '#b42318', 'icon' => 'target'],
            ['id' => 'danca', 'color' => '#9333ea', 'icon' => 'heart-pulse'],
        ];
    }

    // ---- Plans -------------------------------------------------------------

    /** @return list<array<string,mixed>> */
    public static function plans(): array
    {
        return [
            ['id' => 1, 'name' => 'Mensal Fit', 'period' => 'mensal', 'price' => 129, 'monthly' => 129,
                'modalities' => ['musculacao', 'funcional'],
                'features' => ['gym', 'app', 'lockers']],
            ['id' => 2, 'name' => 'Trimestral Plus', 'period' => 'trimestral', 'price' => 327, 'monthly' => 109,
                'modalities' => ['musculacao', 'funcional', 'spinning', 'crossfit'],
                'features' => ['gym', 'app', 'lockers', 'classes', 'assessment'], 'popular' => true],
            ['id' => 3, 'name' => 'Anual Black', 'period' => 'anual', 'price' => 1068, 'monthly' => 89,
                'modalities' => ['musculacao', 'funcional', 'spinning', 'crossfit', 'yoga', 'pilates', 'jumpfit', 'natacao', 'boxe', 'danca'],
                'features' => ['gym', 'app', 'lockers', 'classes', 'assessment', 'personal', 'nutrition']],
            ['id' => 4, 'name' => 'Aulas Coletivas', 'period' => 'mensal', 'price' => 99, 'monthly' => 99,
                'modalities' => ['spinning', 'yoga', 'pilates', 'jumpfit', 'danca'],
                'features' => ['classes', 'app', 'lockers']],
        ];
    }

    // ---- Instructors -------------------------------------------------------

    /** @return list<array<string,mixed>> */
    public static function instructors(): array
    {
        return [
            ['id' => 1, 'name' => 'Rafael Lima', 'photo' => self::photo('inst1'), 'specialties' => ['musculacao', 'funcional'], 'bioKey' => 'rafael', 'rating' => 4.9],
            ['id' => 2, 'name' => 'Camila Souza', 'photo' => self::photo('inst2'), 'specialties' => ['yoga', 'pilates'], 'bioKey' => 'camila', 'rating' => 4.8],
            ['id' => 3, 'name' => 'Bruno Carvalho', 'photo' => self::photo('inst3'), 'specialties' => ['crossfit', 'funcional'], 'bioKey' => 'bruno', 'rating' => 4.7],
            ['id' => 4, 'name' => 'Patrícia Gomes', 'photo' => self::photo('inst4'), 'specialties' => ['spinning', 'jumpfit'], 'bioKey' => 'patricia', 'rating' => 4.9],
            ['id' => 5, 'name' => 'Diego Martins', 'photo' => self::photo('inst5'), 'specialties' => ['boxe', 'funcional'], 'bioKey' => 'diego', 'rating' => 4.6],
            ['id' => 6, 'name' => 'Letícia Alves', 'photo' => self::photo('inst6'), 'specialties' => ['danca', 'jumpfit'], 'bioKey' => 'leticia', 'rating' => 4.8],
        ];
    }

    // ---- Weekly classes (grade semanal) ------------------------------------

    /** @return list<array<string,mixed>> */
    public static function classes(): array
    {
        return [
            ['id' => 1, 'modality' => 'crossfit', 'instructorId' => 3, 'weekday' => 1, 'start' => '06:00', 'duration' => 60, 'capacity' => 16, 'enrolled' => 14, 'room' => 'Box 1'],
            ['id' => 2, 'modality' => 'spinning', 'instructorId' => 4, 'weekday' => 1, 'start' => '07:00', 'duration' => 45, 'capacity' => 20, 'enrolled' => 20, 'room' => 'Sala Bike'],
            ['id' => 3, 'modality' => 'yoga', 'instructorId' => 2, 'weekday' => 1, 'start' => '18:00', 'duration' => 60, 'capacity' => 18, 'enrolled' => 11, 'room' => 'Studio 2'],
            ['id' => 4, 'modality' => 'funcional', 'instructorId' => 1, 'weekday' => 2, 'start' => '06:00', 'duration' => 50, 'capacity' => 22, 'enrolled' => 17, 'room' => 'Área Funcional'],
            ['id' => 5, 'modality' => 'pilates', 'instructorId' => 2, 'weekday' => 2, 'start' => '09:00', 'duration' => 50, 'capacity' => 12, 'enrolled' => 9, 'room' => 'Studio 2'],
            ['id' => 6, 'modality' => 'boxe', 'instructorId' => 5, 'weekday' => 2, 'start' => '19:00', 'duration' => 60, 'capacity' => 16, 'enrolled' => 13, 'room' => 'Ringue'],
            ['id' => 7, 'modality' => 'jumpfit', 'instructorId' => 4, 'weekday' => 3, 'start' => '07:00', 'duration' => 45, 'capacity' => 24, 'enrolled' => 19, 'room' => 'Studio 1'],
            ['id' => 8, 'modality' => 'crossfit', 'instructorId' => 3, 'weekday' => 3, 'start' => '18:00', 'duration' => 60, 'capacity' => 16, 'enrolled' => 16, 'room' => 'Box 1'],
            ['id' => 9, 'modality' => 'danca', 'instructorId' => 6, 'weekday' => 4, 'start' => '19:00', 'duration' => 55, 'capacity' => 24, 'enrolled' => 21, 'room' => 'Studio 1'],
            ['id' => 10, 'modality' => 'spinning', 'instructorId' => 4, 'weekday' => 4, 'start' => '06:00', 'duration' => 45, 'capacity' => 20, 'enrolled' => 12, 'room' => 'Sala Bike'],
            ['id' => 11, 'modality' => 'funcional', 'instructorId' => 1, 'weekday' => 5, 'start' => '18:00', 'duration' => 50, 'capacity' => 22, 'enrolled' => 18, 'room' => 'Área Funcional'],
            ['id' => 12, 'modality' => 'yoga', 'instructorId' => 2, 'weekday' => 6, 'start' => '09:00', 'duration' => 60, 'capacity' => 18, 'enrolled' => 8, 'room' => 'Studio 2'],
        ];
    }

    // ---- Workout sheets (fichas) -------------------------------------------

    /** @return list<array<string,mixed>> */
    public static function workouts(): array
    {
        return [
            ['id' => 1, 'name' => 'Treino A — Peito e Tríceps', 'focus' => 'hipertrofia', 'level' => 'intermediario', 'split' => 'A', 'exercises' => [
                ['name' => 'Supino reto', 'sets' => 4, 'reps' => '10-12', 'rest' => 90],
                ['name' => 'Supino inclinado halteres', 'sets' => 3, 'reps' => '12', 'rest' => 60],
                ['name' => 'Crucifixo máquina', 'sets' => 3, 'reps' => '15', 'rest' => 45],
                ['name' => 'Tríceps corda', 'sets' => 4, 'reps' => '12-15', 'rest' => 45],
                ['name' => 'Tríceps francês', 'sets' => 3, 'reps' => '12', 'rest' => 45],
            ]],
            ['id' => 2, 'name' => 'Treino B — Costas e Bíceps', 'focus' => 'hipertrofia', 'level' => 'intermediario', 'split' => 'B', 'exercises' => [
                ['name' => 'Puxada frente', 'sets' => 4, 'reps' => '10-12', 'rest' => 90],
                ['name' => 'Remada curvada', 'sets' => 4, 'reps' => '10', 'rest' => 90],
                ['name' => 'Remada unilateral', 'sets' => 3, 'reps' => '12', 'rest' => 60],
                ['name' => 'Rosca direta', 'sets' => 4, 'reps' => '12', 'rest' => 45],
                ['name' => 'Rosca martelo', 'sets' => 3, 'reps' => '12-15', 'rest' => 45],
            ]],
            ['id' => 3, 'name' => 'Treino C — Pernas Completo', 'focus' => 'hipertrofia', 'level' => 'avancado', 'split' => 'C', 'exercises' => [
                ['name' => 'Agachamento livre', 'sets' => 4, 'reps' => '8-10', 'rest' => 120],
                ['name' => 'Leg press 45°', 'sets' => 4, 'reps' => '12', 'rest' => 90],
                ['name' => 'Cadeira extensora', 'sets' => 3, 'reps' => '15', 'rest' => 45],
                ['name' => 'Mesa flexora', 'sets' => 3, 'reps' => '12', 'rest' => 60],
                ['name' => 'Panturrilha em pé', 'sets' => 4, 'reps' => '20', 'rest' => 30],
            ]],
            ['id' => 4, 'name' => 'Full Body Iniciante', 'focus' => 'condicionamento', 'level' => 'iniciante', 'split' => 'Full', 'exercises' => [
                ['name' => 'Agachamento livre', 'sets' => 3, 'reps' => '12', 'rest' => 60],
                ['name' => 'Supino máquina', 'sets' => 3, 'reps' => '12', 'rest' => 60],
                ['name' => 'Puxada frente', 'sets' => 3, 'reps' => '12', 'rest' => 60],
                ['name' => 'Desenvolvimento máquina', 'sets' => 3, 'reps' => '12', 'rest' => 60],
                ['name' => 'Prancha', 'sets' => 3, 'reps' => '30s', 'rest' => 30],
            ]],
            ['id' => 5, 'name' => 'Emagrecimento HIIT', 'focus' => 'emagrecimento', 'level' => 'intermediario', 'split' => 'HIIT', 'exercises' => [
                ['name' => 'Burpees', 'sets' => 4, 'reps' => '15', 'rest' => 30],
                ['name' => 'Mountain climbers', 'sets' => 4, 'reps' => '40s', 'rest' => 30],
                ['name' => 'Kettlebell swing', 'sets' => 4, 'reps' => '20', 'rest' => 40],
                ['name' => 'Box jump', 'sets' => 4, 'reps' => '12', 'rest' => 40],
                ['name' => 'Corrida na esteira', 'sets' => 1, 'reps' => '15min', 'rest' => 0],
            ]],
            ['id' => 6, 'name' => 'Força Powerlifting', 'focus' => 'forca', 'level' => 'avancado', 'split' => 'Força', 'exercises' => [
                ['name' => 'Agachamento', 'sets' => 5, 'reps' => '5', 'rest' => 180],
                ['name' => 'Supino reto', 'sets' => 5, 'reps' => '5', 'rest' => 180],
                ['name' => 'Levantamento terra', 'sets' => 5, 'reps' => '3', 'rest' => 180],
                ['name' => 'Barra fixa', 'sets' => 4, 'reps' => '6-8', 'rest' => 120],
            ]],
            ['id' => 7, 'name' => 'Push (Empurrar)', 'focus' => 'hipertrofia', 'level' => 'intermediario', 'split' => 'Push', 'exercises' => [
                ['name' => 'Desenvolvimento militar', 'sets' => 4, 'reps' => '8-10', 'rest' => 90],
                ['name' => 'Supino inclinado', 'sets' => 4, 'reps' => '10', 'rest' => 90],
                ['name' => 'Elevação lateral', 'sets' => 4, 'reps' => '15', 'rest' => 45],
                ['name' => 'Tríceps testa', 'sets' => 3, 'reps' => '12', 'rest' => 45],
            ]],
            ['id' => 8, 'name' => 'Pull (Puxar)', 'focus' => 'hipertrofia', 'level' => 'intermediario', 'split' => 'Pull', 'exercises' => [
                ['name' => 'Levantamento terra', 'sets' => 4, 'reps' => '6-8', 'rest' => 120],
                ['name' => 'Barra fixa', 'sets' => 4, 'reps' => '8-10', 'rest' => 90],
                ['name' => 'Remada cavalinho', 'sets' => 3, 'reps' => '12', 'rest' => 60],
                ['name' => 'Rosca scott', 'sets' => 3, 'reps' => '12', 'rest' => 45],
            ]],
            ['id' => 9, 'name' => 'Condicionamento Funcional', 'focus' => 'condicionamento', 'level' => 'iniciante', 'split' => 'Func', 'exercises' => [
                ['name' => 'Agachamento com salto', 'sets' => 3, 'reps' => '15', 'rest' => 45],
                ['name' => 'Flexão de braço', 'sets' => 3, 'reps' => '12', 'rest' => 45],
                ['name' => 'Afundo alternado', 'sets' => 3, 'reps' => '20', 'rest' => 45],
                ['name' => 'Abdominal remador', 'sets' => 3, 'reps' => '20', 'rest' => 30],
            ]],
            ['id' => 10, 'name' => 'Saúde & Mobilidade', 'focus' => 'saude', 'level' => 'iniciante', 'split' => 'Mob', 'exercises' => [
                ['name' => 'Caminhada inclinada', 'sets' => 1, 'reps' => '20min', 'rest' => 0],
                ['name' => 'Alongamento dinâmico', 'sets' => 2, 'reps' => '10', 'rest' => 30],
                ['name' => 'Glúteo na máquina', 'sets' => 3, 'reps' => '15', 'rest' => 45],
                ['name' => 'Prancha lateral', 'sets' => 3, 'reps' => '30s', 'rest' => 30],
            ]],
        ];
    }

    // ---- Students (~30) ----------------------------------------------------

    private const FIRST = ['Lucas', 'Mariana', 'Pedro', 'Juliana', 'Gabriel', 'Beatriz', 'Felipe', 'Carla', 'Rodrigo', 'Amanda', 'Thiago', 'Larissa', 'André', 'Fernanda', 'Marcelo', 'Vanessa', 'Gustavo', 'Priscila', 'Eduardo', 'Renata', 'Vinícius', 'Aline', 'Leonardo', 'Bianca', 'Ricardo', 'Tatiane', 'Daniel', 'Carolina', 'Henrique', 'Isabela'];
    private const LAST = ['Silva', 'Santos', 'Oliveira', 'Souza', 'Costa', 'Pereira', 'Almeida', 'Ferreira', 'Rodrigues', 'Gomes', 'Martins', 'Araújo', 'Ribeiro', 'Carvalho', 'Lima'];
    private const GOALS = ['emagrecimento', 'hipertrofia', 'condicionamento', 'saude', 'forca'];
    private const STATUSES = ['ativo', 'ativo', 'ativo', 'ativo', 'ativo', 'ativo', 'inadimplente', 'inadimplente', 'inativo'];

    private static function lower(string $s): string
    {
        // Mirror JS toLowerCase for ascii email composition (matches react seed).
        return mb_strtolower($s);
    }

    /** @return list<array<string,mixed>> */
    public static function students(): array
    {
        $plans = self::plans();
        $workouts = self::workouts();
        $out = [];
        for ($i = 0; $i < 30; $i++) {
            $first = self::FIRST[$i % count(self::FIRST)];
            $last = self::LAST[($i * 3) % count(self::LAST)];
            $name = "{$first} {$last}";
            $planId = $plans[($i * 7) % count($plans)]['id'];
            $status = self::STATUSES[$i % count(self::STATUSES)];
            $goal = self::GOALS[$i % count(self::GOALS)];
            $dueDay = (($i * 5) % 27) + 1;
            $birthMonth = ($i % 12) + 1;
            $birthDay = (($i * 3) % 27) + 1;
            $birthYear = 1980 + ($i % 25);
            $frequency = $status === 'ativo' ? 8 + (($i * 3) % 18) : ($status === 'inadimplente' ? 2 + ($i % 6) : $i % 2);
            $workoutId = $status === 'inativo' ? null : $workouts[($i * 2) % count($workouts)]['id'];
            $phone = '(11) 9' . substr((string) (40000000 + $i * 137911), 0, 4) . '-' . substr((string) (1000 + $i * 31), 0, 4);
            $out[] = [
                'id' => $i + 1,
                'name' => $name,
                'email' => self::lower($first) . '.' . self::lower($last) . '@email.com',
                'phone' => $phone,
                'photo' => self::photo('s' . ($i + 1)),
                'planId' => $planId,
                'status' => $status,
                'enrolledAt' => self::monthsAgo(($i % 18) + 1),
                'birthDate' => sprintf('%d-%02d-%02d', $birthYear, $birthMonth, $birthDay),
                'dueDay' => $dueDay,
                'frequency' => $frequency,
                'goal' => $goal,
                'workoutId' => $workoutId,
            ];
        }
        return $out;
    }

    // ---- Check-ins ---------------------------------------------------------

    /** @return list<array<string,mixed>> */
    public static function checkins(): array
    {
        $students = self::students();
        $active = array_values(array_filter($students, fn ($s) => $s['status'] !== 'inativo'));
        $n = count($active);
        $out = [];
        $seq = 0;
        for ($d = 30; $d >= 1; $d--) {
            $count = 12 + (($d * 7) % 18);
            for ($k = 0; $k < $count; $k++) {
                $stu = $active[($d * 3 + $k) % $n];
                $hour = 6 + (($d + $k) % 16);
                $min = ($k * 7) % 60;
                $date = self::today();
                $date->modify("-{$d} day");
                $date->setTime($hour, $min, 0);
                $out[] = ['id' => ++$seq, 'studentId' => $stu['id'], 'at' => $date->format('c')];
            }
        }
        for ($k = 0; $k < 24; $k++) {
            $stu = $active[($k * 5) % $n];
            $hour = 6 + ($k % 15);
            $min = ($k * 11) % 60;
            $date = self::today();
            $date->setTime($hour, $min, 0);
            $out[] = ['id' => ++$seq, 'studentId' => $stu['id'], 'at' => $date->format('c')];
        }
        return $out;
    }

    // ---- Payments (mensalidades) -------------------------------------------

    /** @return list<array<string,mixed>> */
    public static function payments(): array
    {
        $students = self::students();
        $plans = self::plans();
        $planById = [];
        foreach ($plans as $p) {
            $planById[$p['id']] = $p;
        }
        $out = [];
        $seq = 0;
        $base = new \DateTime('first day of this month');
        foreach ($students as $stu) {
            $plan = $planById[$stu['planId']];
            for ($m = 5; $m >= 0; $m--) {
                $d = (clone $base)->modify("-{$m} month");
                $year = (int) $d->format('Y');
                $month = (int) $d->format('n');
                $competence = sprintf('%d-%02d', $year, $month);
                $dueDate = sprintf('%d-%02d-%02d', $year, $month, $stu['dueDay']);
                $status = 'pago';
                $paidAt = $dueDate;
                if ($m === 0) {
                    if ($stu['status'] === 'inadimplente') {
                        $status = 'atrasado';
                        $paidAt = null;
                    } elseif ($stu['status'] === 'inativo') {
                        $status = 'pendente';
                        $paidAt = null;
                    } else {
                        $pending = $stu['id'] % 4 === 0;
                        $status = $pending ? 'pendente' : 'pago';
                        $paidAt = $pending ? null : $dueDate;
                    }
                }
                $out[] = [
                    'id' => ++$seq,
                    'studentId' => $stu['id'],
                    'planId' => $plan['id'],
                    'competence' => $competence,
                    'amount' => $plan['monthly'],
                    'status' => $status,
                    'dueDate' => $dueDate,
                    'paidAt' => $paidAt,
                ];
            }
        }
        return $out;
    }

    // ---- Period series for charts (last 8 months) --------------------------

    /** @return array<string,mixed> */
    public static function periodSeries(): array
    {
        // pt-BR short month labels (matches react `toLocaleDateString('pt-BR', { month: 'short' })`).
        $ptShort = ['jan.', 'fev.', 'mar.', 'abr.', 'mai.', 'jun.', 'jul.', 'ago.', 'set.', 'out.', 'nov.', 'dez.'];
        $months = [];
        // Anchor to the first of the current month so subtracting months never
        // overflows day-of-month (matches react month sequence).
        $base = new \DateTime('first day of this month');
        for ($m = 7; $m >= 0; $m--) {
            $d = (clone $base)->modify("-{$m} month");
            $months[] = $ptShort[(int) $d->format('n') - 1];
        }
        return [
            'categories' => $months,
            'newStudents' => [9, 12, 8, 15, 11, 18, 14, 21],
            'revenue' => [18900, 21300, 19800, 24100, 22600, 27800, 25400, 30200],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function dashboardNotifications(): array
    {
        return [
            ['id' => 1, 'key' => 'payment', 'name' => 'Lucas Silva', 'time' => 'Há 6 min', 'read' => false],
            ['id' => 2, 'key' => 'newStudent', 'name' => 'Isabela Lima', 'time' => 'Há 38 min', 'read' => false],
            ['id' => 3, 'key' => 'classFull', 'name' => 'CrossFit 18h', 'time' => 'Há 1 hora', 'read' => false],
        ];
    }

    // ---- Lookups (mirror query.ts) -----------------------------------------

    public static function planName(int $id): string
    {
        foreach (self::plans() as $p) {
            if ($p['id'] === $id) {
                return $p['name'];
            }
        }
        return '—';
    }
}
