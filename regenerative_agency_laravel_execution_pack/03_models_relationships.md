# 03 — Models and Relationships

## Core Content

### Setting
Fields: `key`, `value`, `type`, `group`.

### Page
Fields: `title`, `slug`, `body`, `status`, `seo_title`, `seo_description`.

Scope:
```php
scopePublished()
```

### Service
Relationships:
```php
deliverables() hasMany ServiceDeliverable
packages() belongsToMany Package
caseStudies() belongsToMany CaseStudy
testimonials() hasMany Testimonial
```

Casts:
```php
is_featured => boolean
is_published => boolean
```

### ServiceDeliverable
Relationship:
```php
service() belongsTo Service
```

### Package
Relationships:
```php
items() hasMany PackageItem
services() belongsToMany Service
products() hasMany Product via related_package_id
```

Casts:
```php
starting_price => decimal:2
is_featured => boolean
is_published => boolean
```

### PackageItem
Relationship:
```php
package() belongsTo Package
```

### CaseStudy
Relationships:
```php
services() belongsToMany Service
testimonials() hasMany Testimonial
```

Casts:
```php
gallery => array
is_featured => boolean
is_published => boolean
```

### Testimonial
Relationships:
```php
service() belongsTo Service
caseStudy() belongsTo CaseStudy
```

## CRM

### Lead
Relationships:
```php
notes() hasMany LeadNote
assignedUser() belongsTo User assigned_to
orders() hasMany Order
projects() hasMany Project
```

Statuses:
```php
new
contacted
qualified
proposal_sent
won
lost
follow_up_later
product_buyer
retainer_client
```

### LeadNote
Relationships:
```php
lead() belongsTo Lead
user() belongsTo User
```

## Products

### ProductCategory
```php
products() hasMany Product
```

### Product
Relationships:
```php
category() belongsTo ProductCategory
files() hasMany ProductFile
relatedService() belongsTo Service
relatedPackage() belongsTo Package
orderItems() hasMany OrderItem
```

Casts:
```php
price => decimal:2
sale_price => decimal:2
gallery => array
included_files => array
```

Accessor:
```php
active_price = sale_price ?? price
```

### ProductFile
```php
product() belongsTo Product
downloads() hasMany Download
```

### Customer
```php
orders() hasMany Order
downloads() hasMany Download
user() belongsTo User nullable
```

### Order
Relationships:
```php
customer() belongsTo Customer
lead() belongsTo Lead
items() hasMany OrderItem
downloads() hasMany Download
```

Payment statuses:
```php
pending
paid
failed
refunded
```

### OrderItem
```php
order() belongsTo Order
product() belongsTo Product
```

### Download
```php
order() belongsTo Order
productFile() belongsTo ProductFile
customer() belongsTo Customer
```

## Blog

### BlogCategory
```php
posts() hasMany Post
```

### Post
```php
category() belongsTo BlogCategory
author() belongsTo User
tags() belongsToMany Tag
```

### Tag
```php
posts() belongsToMany Post
```

## Free Resources

### FreeResource
```php
downloads() hasMany ResourceDownload
relatedService() belongsTo Service
relatedPackage() belongsTo Package
```

### ResourceDownload
```php
freeResource() belongsTo FreeResource
lead() belongsTo Lead
```

## Other

### Faq
Polymorphic:
```php
faqable() morphTo
```

### MediaItem
```php
uploader() belongsTo User uploaded_by
```

### FormSubmission
Cast:
```php
payload => array
```

### Project
```php
lead() belongsTo Lead
customer() belongsTo Customer client_id
```
