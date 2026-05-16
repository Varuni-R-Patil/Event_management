import graphviz

# Create the ER diagram using Graphviz
er = graphviz.Digraph(format='png')
er.attr(rankdir='LR', size='10')

# Define entities and attributes
entities = {
    "User": ["user_id (PK)", "username", "password", "role"],
    "Venue": ["venue_id (PK)", "name", "location", "capacity"],
    "Event": ["event_id (PK)", "title", "date", "time", "description", "venue_id (FK)", "organizer_id (FK)"],
    "Booking": ["booking_id (PK)", "user_id (FK)", "venue_id (FK)", "event_id (FK)", "booking_date", "status"],
    "Report": ["report_id (PK)", "type", "generated_by (FK)", "generated_on", "event_id (FK)", "venue_id (FK)"],
    "SystemInfo": ["system_id (PK)", "company_name", "address", "email", "phone"]
}

# Add entity nodes
for entity, attributes in entities.items():
    label = f"{entity}\n" + "\n".join(attributes)
    er.node(entity, label=label, shape='record')

# Define relationships with cardinality
relationships = [
    ("User", "Event", "1", "M", "organizes"),
    ("User", "Booking", "1", "M", "makes"),
    ("User", "Report", "1", "M", "generates"),
    ("Venue", "Event", "1", "M", "hosts"),
    ("Venue", "Booking", "1", "M", "receives"),
    ("Event", "Booking", "1", "M", "includes"),
    ("Event", "Report", "1", "1", "summarized_by"),
    ("Venue", "Report", "1", "1", "summarized_by"),
    ("SystemInfo", "User", "1", "1", "manages")
]

# Add edges with labels
for from_entity, to_entity, from_card, to_card, relation in relationships:
    er.edge(from_entity, to_entity, label=f"{from_card}:{to_card} {relation}")

# Render the diagram
er.render('event_management_er_diagram', view=True)
