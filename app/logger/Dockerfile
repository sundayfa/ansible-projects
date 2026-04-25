FROM python:3.11-slim
WORKDIR /app
RUN pip install --no-cache-dir pyyaml
COPY watcher.py rules.yaml /app/
CMD ["python", "-u", "/app/watcher.py"]
