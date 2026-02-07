# Use the official Nginx image as the base
FROM nginx:alpine

# Add www-data user to match the PHP container
RUN adduser -D -H -u 82 -s /bin/bash www-data -G www-data

# Copy only Nginx configurations (project files mounted as volume)
COPY ./docker/nginx/nginx.conf /etc/nginx/nginx.conf
COPY ./docker/nginx/conf.d/ /etc/nginx/conf.d/

# Create /var/www directory
RUN mkdir -p /var/www

# Expose ports (fixed typo: 433 -> 443)
EXPOSE 80 443

CMD ["nginx", "-g", "daemon off;"]
