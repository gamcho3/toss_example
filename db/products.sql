CREATE TABLE products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL COMMENT '상품명',
    image_path VARCHAR(255) NOT NULL COMMENT '상품 이미지 경로',
    price INT NOT NULL COMMENT '가격',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '생성 날짜'
);

INSERT INTO products (name, image_path, price) VALUES
('화이트 반팔 티셔츠', 'https://source.unsplash.com/random/300x300/?tshirt,clothing', 19000),
('블랙 오버핏 후드', 'https://source.unsplash.com/random/300x300/?hoodie,clothing', 49000),
('베이직 데님 팬츠', 'https://source.unsplash.com/random/300x300/?jeans,clothing', 59000),
('그레이 맨투맨', 'https://source.unsplash.com/random/300x300/?sweatshirt,clothing', 39000),
('베이지 치노 팬츠', 'https://source.unsplash.com/random/300x300/?chinos,clothing', 45000),
('네이비 셔츠', 'https://source.unsplash.com/random/300x300/?shirt,clothing', 45000),
('블랙 슬랙스', 'https://source.unsplash.com/random/300x300/?slacks,clothing', 52000),
('카키 야상 자켓', 'https://source.unsplash.com/random/300x300/?jacket,clothing', 89000),
('화이트 스니커즈', 'https://source.unsplash.com/random/300x300/?sneakers,clothing', 79000),
('캔버스 에코백', 'https://source.unsplash.com/random/300x300/?bag,clothing', 29000);