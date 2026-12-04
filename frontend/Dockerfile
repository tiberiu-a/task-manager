FROM node:24-alpine AS vite_dev

WORKDIR /app
COPY package.json package-lock.json ./
RUN npm install
COPY . .
EXPOSE 5173
CMD [ "npm", "run", "dev", "--", "--host" ]

FROM node:24-alpine AS vite_build
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
ARG VITE_API_URL
RUN npm run build

FROM nginx:stable-alpine AS nginx_prod
COPY --from=vite_build /app/dist /usr/share/nginx/html