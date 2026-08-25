### tbl_users

| Column | Type | Attributes |
| :--- | :--- | :--- |
| id | pk | |
| name | varchar(50) | |
| email | varchar(50) | unique |
| password | varchar(100) | |
| created_at | timestamp | |
| updated_at | timestamp | |

### tbl_categories

| Column | Type | Attributes |
| :--- | :--- | :--- |
| id | pk | |
| cate_name | varchar(50) | |
| user_id | fk | references tbl_users |
| created_at | timestamp | |
| updated_at | timestamp | |

### tbl_brands

| Column | Type | Attributes |
| :--- | :--- | :--- |
| id | pk | |
| brand_name | varchar(50) | |
| cate_id | fk | references tbl_categories |
| user_id | fk | references tbl_users |
| created_at | timestamp | |
| updated_at | timestamp | |

### tbl_product

| Column | Type | Attributes |
| :--- | :--- | :--- |
| id | pk | |
| pro_name | varchar(50) | |
| qty | int | |
| price | decimal(10,2) | |
| cate_id | fk | references tbl_categories |
| brand_id | fk | references tbl_brands |
| description | text | optional |
| user_id | fk | references tbl_users |
| image | varchar(255) | |
| created_at | timestamp | |
| updated_at | timestamp | |

### tbl_logo

| Column | Type | Attributes |
| :--- | :--- | :--- |
| id | pk | |
| image | varchar(255) | |
| user_id | fk | references tbl_users |
| created_at | timestamp | |
| updated_at | timestamp | |

### tbl_banner

| Column | Type | Attributes |
| :--- | :--- | :--- |
| id | pk | |
| image | varchar(255) | |
| title | varchar(50) | |
| description | text | |
| user_id | fk | references tbl_users |
| created_at | timestamp | |
| updated_at | timestamp | |
