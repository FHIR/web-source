# Resource obs-encounter-example-2 (Encounter)



## Resource Content

```json
{
  "resourceType" : "Encounter",
  "id" : "obs-encounter-example-2",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/core/StructureDefinition/us-core-encounter|6.1.0"]
  },
  "identifier" : [{
    "use" : "usual",
    "system" : "urn:oid:2.16.840.1.113883.19.5.1.698.8",
    "value" : "20005104252"
  }],
  "status" : "finished",
  "class" : {
    "system" : "http://terminology.hl7.org/CodeSystem/v3-ActCode",
    "code" : "OBSENC",
    "display" : "observation encounter"
  },
  "type" : [{
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "version" : "http://snomed.info/sct/731000124108",
      "code" : "448951000124107",
      "display" : "Admission to observation unit (procedure)"
    }],
    "text" : "Observation bed"
  }],
  "subject" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "period" : {
    "start" : "2024-02-02T03:02:00+00:00",
    "end" : "2024-02-02T17:00:00+00:00"
  },
  "diagnosis" : [{
    "condition" : {
      "reference" : "Condition/panic-attack-condition-example-1",
      "display" : "Panic Attack"
    }
  }],
  "location" : [{
    "location" : {
      "reference" : "Location/obs-location-example-1",
      "display" : "Hospital bed - OBSERVATION"
    },
    "physicalType" : {
      "coding" : [{
        "system" : "http://terminology.hl7.org/CodeSystem/location-physical-type",
        "code" : "wa",
        "display" : "Ward"
      }]
    },
    "period" : {
      "start" : "2024-02-01T21:02:00+00:00",
      "end" : "2024-02-02T03:00:00+00:00"
    }
  }],
  "partOf" : {
    "reference" : "Encounter/discharge-encounter-example-3",
    "identifier" : {
      "use" : "usual",
      "system" : "urn:oid:2.16.840.1.113883.19.5.1.698.8",
      "value" : "40005104253"
    }
  }
}

```
