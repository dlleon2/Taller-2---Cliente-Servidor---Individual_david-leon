-- Script de creación de base de datos para el sistema de Gimnasio
-- Este script crea las tablas en el SERVIDOR de base de datos PostgreSQL

-- Crear base de datos (ejecutar como superusuario)
-- CREATE DATABASE gimnasio_db;
-- \c gimnasio_db;

-- Tabla de Miembros
CREATE TABLE IF NOT EXISTS members (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    registration_date DATE NOT NULL DEFAULT CURRENT_DATE,
    status VARCHAR(20) DEFAULT 'active' CHECK (status IN ('active', 'inactive', 'suspended')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Clases
CREATE TABLE IF NOT EXISTS classes (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    instructor VARCHAR(100) NOT NULL,
    schedule_time TIME NOT NULL,
    schedule_days VARCHAR(50) NOT NULL, -- Ej: 'Lunes, Miércoles, Viernes'
    capacity INTEGER NOT NULL CHECK (capacity > 0),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Tipos de Membresía
CREATE TABLE IF NOT EXISTS membership_types (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    duration_days INTEGER NOT NULL CHECK (duration_days > 0),
    description TEXT
);

-- Tabla de Pagos
CREATE TABLE IF NOT EXISTS payments (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    membership_type_id INTEGER NOT NULL REFERENCES membership_types(id),
    amount DECIMAL(10, 2) NOT NULL CHECK (amount >= 0),
    payment_date DATE NOT NULL DEFAULT CURRENT_DATE,
    payment_method VARCHAR(50) DEFAULT 'cash' CHECK (payment_method IN ('cash', 'card', 'transfer')),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar datos de ejemplo para tipos de membresía
INSERT INTO membership_types (name, price, duration_days, description) VALUES
    ('Mensual', 50.00, 30, 'Membresía mensual estándar'),
    ('Trimestral', 135.00, 90, 'Membresía trimestral con descuento'),
    ('Anual', 500.00, 365, 'Membresía anual con máximo descuento')
ON CONFLICT (name) DO NOTHING;

-- Insertar datos de ejemplo
INSERT INTO members (name, email, phone, registration_date) VALUES
    ('Juan Pérez', 'juan.perez@email.com', '0987654321', '2024-01-15'),
    ('María García', 'maria.garcia@email.com', '0987654322', '2024-02-20'),
    ('Carlos López', 'carlos.lopez@email.com', '0987654323', '2024-03-10')
ON CONFLICT (email) DO NOTHING;

INSERT INTO classes (name, instructor, schedule_time, schedule_days, capacity, description) VALUES
    ('Yoga Matutino', 'Ana Martínez', '08:00:00', 'Lunes, Miércoles, Viernes', 20, 'Clase de yoga para principiantes'),
    ('CrossFit', 'Pedro Rodríguez', '18:00:00', 'Martes, Jueves, Sábado', 15, 'Entrenamiento de alta intensidad'),
    ('Pilates', 'Laura Sánchez', '10:00:00', 'Lunes, Miércoles, Viernes', 18, 'Clase de pilates para fortalecimiento')
ON CONFLICT DO NOTHING;


-- =====================================================================
-- MÓDULOS NUEVOS
-- =====================================================================

-- Módulo Servicios: servicios que ofrece el gimnasio
CREATE TABLE IF NOT EXISTS services (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    duration_minutes INTEGER NOT NULL CHECK (duration_minutes > 0),
    status VARCHAR(20) NOT NULL DEFAULT 'active' CHECK (status IN ('active', 'inactive')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Módulo Casilleros: casilleros y su asignación a miembros
CREATE TABLE IF NOT EXISTS lockers (
    id SERIAL PRIMARY KEY,
    number VARCHAR(10) NOT NULL UNIQUE,
    size VARCHAR(10) NOT NULL DEFAULT 'medium' CHECK (size IN ('small', 'medium', 'large')),
    location VARCHAR(100) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'available' CHECK (status IN ('available', 'occupied', 'maintenance')),
    member_id INTEGER REFERENCES members(id) ON DELETE SET NULL,
    assigned_until DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Si se elimina un miembro, su casillero vuelve a quedar disponible
CREATE OR REPLACE FUNCTION release_lockers_of_member() RETURNS TRIGGER AS $$
BEGIN
    UPDATE lockers SET status = 'available', member_id = NULL, assigned_until = NULL WHERE member_id = OLD.id;
    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trg_release_lockers_of_member ON members;
CREATE TRIGGER trg_release_lockers_of_member
    BEFORE DELETE ON members
    FOR EACH ROW EXECUTE FUNCTION release_lockers_of_member();

-- Módulo Rutinas de ejercicios: rutina (cabecera) + ejercicios (detalle)
CREATE TABLE IF NOT EXISTS routines (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    member_id INTEGER REFERENCES members(id) ON DELETE SET NULL,
    level VARCHAR(20) NOT NULL DEFAULT 'beginner' CHECK (level IN ('beginner', 'intermediate', 'advanced')),
    objective VARCHAR(150) NOT NULL,
    days_per_week INTEGER NOT NULL DEFAULT 3 CHECK (days_per_week BETWEEN 1 AND 7),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS routine_exercises (
    id SERIAL PRIMARY KEY,
    routine_id INTEGER NOT NULL REFERENCES routines(id) ON DELETE CASCADE,
    day_number INTEGER NOT NULL DEFAULT 1 CHECK (day_number BETWEEN 1 AND 7),
    exercise_name VARCHAR(100) NOT NULL,
    muscle_group VARCHAR(50) NOT NULL,
    sets INTEGER NOT NULL CHECK (sets BETWEEN 1 AND 20),
    reps INTEGER NOT NULL CHECK (reps BETWEEN 1 AND 100),
    rest_seconds INTEGER NOT NULL DEFAULT 60 CHECK (rest_seconds BETWEEN 0 AND 600)
);

-- Módulo Alimentación - Dieta semanal: plan semanal + comidas por día
CREATE TABLE IF NOT EXISTS diet_plans (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    name VARCHAR(100) NOT NULL,
    goal VARCHAR(20) NOT NULL DEFAULT 'maintain' CHECK (goal IN ('lose', 'maintain', 'gain')),
    week_start DATE NOT NULL,
    daily_calories INTEGER NOT NULL CHECK (daily_calories BETWEEN 800 AND 6000),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS diet_meals (
    id SERIAL PRIMARY KEY,
    diet_plan_id INTEGER NOT NULL REFERENCES diet_plans(id) ON DELETE CASCADE,
    day_of_week INTEGER NOT NULL CHECK (day_of_week BETWEEN 1 AND 7), -- 1 = Lunes ... 7 = Domingo
    meal_type VARCHAR(20) NOT NULL CHECK (meal_type IN ('breakfast', 'snack_am', 'lunch', 'snack_pm', 'dinner')),
    description VARCHAR(255) NOT NULL,
    calories INTEGER NOT NULL DEFAULT 0 CHECK (calories BETWEEN 0 AND 3000)
);

-- Módulo Accesos: registro de entradas/salidas (permitidas y denegadas)
CREATE TABLE IF NOT EXISTS access_logs (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    check_in TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    check_out TIMESTAMP,
    method VARCHAR(20) NOT NULL DEFAULT 'card' CHECK (method IN ('card', 'qr', 'manual')),
    result VARCHAR(10) NOT NULL CHECK (result IN ('granted', 'denied')),
    reason VARCHAR(150),
    CONSTRAINT access_checkout_after_checkin CHECK (check_out IS NULL OR check_out >= check_in)
);

-- Módulo Productos: productos que vende el gimnasio
CREATE TABLE IF NOT EXISTS products (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    category VARCHAR(20) NOT NULL CHECK (category IN ('supplement', 'drink', 'clothing', 'accessory', 'other')),
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    stock INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0),
    min_stock INTEGER NOT NULL DEFAULT 5 CHECK (min_stock >= 0),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Datos de ejemplo de los módulos nuevos
INSERT INTO services (name, description, price, duration_minutes, status) VALUES
    ('Entrenamiento personal', 'Sesión 1 a 1 con entrenador certificado', 15.00, 60, 'active'),
    ('Asesoría nutricional', 'Evaluación y plan de alimentación', 20.00, 45, 'active'),
    ('Sauna', 'Acceso al área de sauna y vapor', 5.00, 30, 'active')
ON CONFLICT (name) DO NOTHING;

INSERT INTO lockers (number, size, location, status) VALUES
    ('A-01', 'small', 'Vestidor hombres', 'available'),
    ('A-02', 'medium', 'Vestidor hombres', 'available'),
    ('B-01', 'medium', 'Vestidor mujeres', 'available'),
    ('B-02', 'large', 'Vestidor mujeres', 'maintenance')
ON CONFLICT (number) DO NOTHING;

INSERT INTO products (name, category, price, stock, min_stock, description) VALUES
    ('Proteína Whey 2lb', 'supplement', 35.00, 12, 5, 'Proteína de suero sabor chocolate'),
    ('Agua 600ml', 'drink', 0.75, 48, 10, 'Agua sin gas'),
    ('Camiseta Gimnasio MVC', 'clothing', 12.00, 3, 5, 'Camiseta dry-fit talla M'),
    ('Guantes de entrenamiento', 'accessory', 9.50, 8, 3, 'Guantes con soporte de muñeca')
ON CONFLICT (name) DO NOTHING;

-- Pagos de ejemplo vigentes (para que el módulo de Accesos permita la entrada)
INSERT INTO payments (member_id, membership_type_id, amount, payment_date, payment_method)
SELECT m.id, t.id, t.price, CURRENT_DATE, 'cash'
FROM members m CROSS JOIN membership_types t
WHERE m.email IN ('juan.perez@email.com', 'maria.garcia@email.com') AND t.name = 'Mensual'
  AND NOT EXISTS (SELECT 1 FROM payments p WHERE p.member_id = m.id);
