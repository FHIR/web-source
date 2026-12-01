# Resource diabetes-condition-example-1 (Condition)



## Resource Content

```json
{
  "resourceType" : "Condition",
  "id" : "diabetes-condition-example-1",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/core/StructureDefinition/us-core-condition-problems-health-concerns|6.1.0"]
  },
  "clinicalStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/condition-clinical",
      "code" : "active",
      "display" : "Active"
    }]
  },
  "verificationStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/condition-ver-status",
      "code" : "confirmed",
      "display" : "Confirmed"
    }],
    "text" : "Confirmed"
  },
  "category" : [{
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/condition-category",
      "code" : "problem-list-item",
      "display" : "Problem List Item"
    }],
    "text" : "Problem List"
  }],
  "code" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "444110003",
      "display" : "Type II diabetes mellitus well controlled"
    },
    {
      "system" : "http://hl7.org/fhir/sid/icd-10-cm",
      "code" : "E11.9",
      "display" : "Type 2 diabetes mellitus without complications"
    }],
    "text" : "Type 2 Diabetes"
  },
  "subject" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "onsetDateTime" : "2020-01-01",
  "recordedDate" : "2024-02-01"
}

```
