CREATE TABLE quotes (
    id SERIAL PRIMARY KEY,
    quote TEXT NOT NULL,
    source VARCHAR(100) NOT NULL,
    favorite BOOLEAN NOT NULL,
    date_entered TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO quotes (quote, source, favorite) VALUES
('Thời gian không chờ một ai', 'Khuyết danh', false),
('Học lập trình web thật thú vị!', 'Albert Einstein', true),
('Yêu là chết trong lòng một ít!', 'Xuân Diệu', false);
