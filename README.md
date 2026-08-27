# LightLab

A simple Year 11 PHP/MySQL assignment that teaches Years 9–10 students how a
light-dependent resistor (LDR) works.

## Run everything

```bash
make start
```

The first run installs PHP and MySQL with Homebrew if needed, creates the
`lightlab` database, and starts the website at:

http://127.0.0.1:8080

No login is required.

## Website screens

1. **Learn** — explains resistance, voltage dividers and common LDR uses.
2. **Experiment** — move a light slider and watch an automatic lamp.
3. **Results** — load, edit and delete experiments stored in MySQL.

## OOP classes

- `Database` — opens the PDO database connection.
- `LightSensor` — represents the LDR and calculates the educational model.
- `Experiment` — creates, reads, updates and deletes experiment records.

## MySQL interaction

The website reads factual LDR information from `light_sensors`. Students write
experiments to `experiments`, then read, update and delete them on the Results
screen. This meets the assignment's two-way data requirement.

## Useful commands

```bash
make setup   # install dependencies and recreate the LightLab database
make run     # run the website after setup
make open    # open the website
make doctor  # show the PHP version
```

Running setup again keeps existing LightLab experiments.

## Documentation

Open `docs/index.html`, or use the Documentation link at the bottom of the site.
