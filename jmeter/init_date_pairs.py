import csv
from datetime import date, datetime, timedelta
import random

def generate_random_date_pairs(num_pairs):
    date_pairs = []
    for _ in range(num_pairs):
        start_date = date(2024, 1, 1) - timedelta(days=random.randint(30, 365))
        end_date = start_date + timedelta(days=random.randint(1, 30))
        date_pairs.append((start_date.isoformat(), end_date.isoformat()))
    return date_pairs

def write_date_pairs_to_csv(date_pairs, filename):
    with open(filename, 'w', newline='') as csvfile:
        fieldnames = ['start_date', 'end_date']
        writer = csv.DictWriter(csvfile, fieldnames=fieldnames)
        
        writer.writeheader()
        for start_date, end_date in date_pairs:
            writer.writerow({'start_date': start_date, 'end_date': end_date})

if __name__ == "__main__":
    num_pairs = 1000
    filename = 'date_pairs.csv'
    date_pairs = generate_random_date_pairs(num_pairs)
    write_date_pairs_to_csv(date_pairs, filename)
    print(f"{num_pairs} random date pairs generated and saved to {filename}.")
