# Frontend Dockerfile
FROM node:18-alpine

# Set working directory
WORKDIR /app

# Install dependencies
# Copy only package.json to leverage Docker cache
COPY package.json ./
RUN npm install

# Copy project files
COPY . .

# Expose port and start development server
EXPOSE 3000
CMD ["npm", "run", "dev"]