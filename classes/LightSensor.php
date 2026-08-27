<?php

declare(strict_types=1);

# LightSensor class for simulating a light sensor
class LightSensor
{
    # Constructor for the LightSensor class
    public function __construct(
        private int $id,
        private string $name,
        private string $fullName,
        private int $darkResistance,
        private float $brightResistance,
        private string $description,
        private string $commonUses,
    ) {
    }

    # Method to get the first light sensor
    public static function first(): self
    {
        $row = Database::pdo()
            ->query('SELECT * FROM light_sensors ORDER BY id LIMIT 1')
            ->fetch();

        if (!$row) {
            throw new RuntimeException('No light sensor was found. Run make setup.');
        }

        return new self(
            (int) $row['id'],
            $row['name'],
            $row['full_name'],
            (int) $row['dark_resistance_kohm'],
            (float) $row['bright_resistance_kohm'],
            $row['description'],
            $row['common_uses'],
        );
    }

    # Method to simulate a light sensor
    public function simulate(int $lightLevel, int $triggerLevel = 30): array
    {
        $lightLevel = max(0, min(100, $lightLevel));
        $triggerLevel = max(10, min(60, $triggerLevel));

        // Logarithmic model between the stored dark and bright values.
        // R(E) = R₁₀ × (E / 10)^(-γ)
        $ratio = $lightLevel / 100;
        $resistance = $this->darkResistance
            * (($this->brightResistance / $this->darkResistance) ** $ratio);
        $outputVoltage = 5 * (10 / ($resistance + 10));

        return [
            'lightLevel' => $lightLevel,
            'resistance' => round($resistance, 2),
            'outputVoltage' => round($outputVoltage, 2),
            'triggerLevel' => $triggerLevel,
            'lampOn' => $lightLevel < $triggerLevel,
        ];
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getFullName(): string { return $this->fullName; }
    public function getDarkResistance(): int { return $this->darkResistance; }
    public function getBrightResistance(): float { return $this->brightResistance; }
    public function getDescription(): string { return $this->description; }
    public function getCommonUses(): string { return $this->commonUses; }
}
